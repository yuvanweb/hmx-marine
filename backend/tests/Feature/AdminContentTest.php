<?php

namespace Tests\Feature;

use App\Jobs\RevalidateFrontendJob;
use App\Models\Division;
use App\Models\GlobalSetting;
use App\Models\Media;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Services\NextRevalidationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
        Storage::fake('public');
        Queue::fake();
        app(NextRevalidationService::class)->flush();
    }

    public function test_photo_upload_converts_to_webp_variants_and_strips_exif(): void
    {
        $page = Page::where('slug', 'about')->firstOrFail();

        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'page', 'owner_id' => $page->id, 'collection' => 'gallery',
            'files' => [$this->jpegWithExif(2000, 1000)], 'alt' => 'Engine room switchboard',
        ], ['Accept' => 'application/json'])->assertCreated();

        $media = Media::firstOrFail();
        $this->assertSame('image/webp', $media->mime_type);
        $this->assertSame('Engine room switchboard', $media->alt);
        $this->assertSame([480, 960, 1600, 2000], array_map('intval', array_keys($media->variants)));
        $this->assertSame(1600, $media->width);

        foreach ($media->variants as $path) {
            Storage::disk('public')->assertExists($path);
            $this->assertMatchesRegularExpression('#^media/\d{4}/\d{2}/[0-9a-f\-]{36}-\d+\.webp$#', $path);
            $bytes = Storage::disk('public')->get($path);
            $this->assertSame('RIFF', substr($bytes, 0, 4));
            $this->assertStringNotContainsString('HMX-SECRET-GPS', $bytes);
            $this->assertStringNotContainsString('Exif', $bytes);
        }
        // The original JPEG is never kept.
        $this->assertEmpty(array_filter(Storage::disk('public')->allFiles(), fn ($f) => str_ends_with($f, '.jpg')));

        Queue::assertPushed(RevalidateFrontendJob::class, fn ($job) => in_array('page:about', $job->tags, true));
    }

    public function test_non_image_disguised_as_jpeg_is_rejected(): void
    {
        $page = Page::where('slug', 'about')->firstOrFail();
        $evil = UploadedFile::fake()->createWithContent('shell.jpg', "<?php echo 'pwned'; ?>");

        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'page', 'owner_id' => $page->id, 'collection' => 'gallery', 'files' => [$evil],
        ], ['Accept' => 'application/json'])->assertUnprocessable();

        $this->assertDatabaseCount('media', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_owner_type_and_collection_are_allowlisted(): void
    {
        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'App\\Models\\User', 'owner_id' => 1, 'collection' => 'gallery', 'files' => [$this->jpegWithExif()],
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('owner_type');

        $service = Service::firstOrFail();
        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'service', 'owner_id' => $service->id, 'collection' => 'downloads', 'files' => [$this->jpegWithExif()],
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('collection');
    }

    public function test_page_background_slots_are_ordered_and_exposed_by_the_api(): void
    {
        $page = Page::where('slug', 'services')->firstOrFail();

        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'page', 'owner_id' => $page->id, 'collection' => 'background',
            'files' => [$this->jpegWithExif(1200, 600), $this->jpegWithExif(900, 600)],
        ], ['Accept' => 'application/json'])->assertCreated();

        $backgrounds = $this->getJson('/api/v1/pages/services')->assertOk()->json('data.backgrounds');
        $this->assertCount(2, $backgrounds);
        $this->assertSame(['background', 'background'], array_column($backgrounds, 'collection'));
        $this->assertSame([1200, 900], array_column($backgrounds, 'width'));
        Queue::assertPushed(RevalidateFrontendJob::class, fn ($job) => in_array('page:services', $job->tags, true));

        // Backgrounds are a page-only slot.
        $this->actingAs($this->admin())->post('/admin/media', [
            'owner_type' => 'service', 'owner_id' => Service::firstOrFail()->id, 'collection' => 'background', 'files' => [$this->jpegWithExif()],
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('collection');
    }

    public function test_hero_upload_replaces_previous_hero_and_its_files(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $admin = $this->admin();
        $upload = fn () => $this->actingAs($admin)->post('/admin/media', [
            'owner_type' => 'page', 'owner_id' => $page->id, 'collection' => 'hero', 'files' => [$this->jpegWithExif()],
        ], ['Accept' => 'application/json'])->assertCreated();

        $upload();
        $first = Media::firstOrFail();
        $upload();

        $this->assertSame(1, $page->media()->where('collection', 'hero')->count());
        $this->assertModelMissing($first);
        foreach ($first->variants as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->getJson('/api/v1/pages/home')->assertJsonPath('data.hero.width', 1200);
    }

    public function test_datasheet_pdf_upload_and_reorder_and_delete(): void
    {
        $category = \App\Models\ProductCategory::create(['slug' => 'automation', 'name' => 'Automation', 'sort_order' => 1]);
        $product = Product::create(['product_category_id' => $category->id, 'slug' => 'plc-module', 'name' => 'PLC Module', 'summary' => 'Test module', 'is_active' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/media', [
            'owner_type' => 'product', 'owner_id' => $product->id, 'collection' => 'datasheet',
            'files' => [UploadedFile::fake()->createWithContent('spec.pdf', "%PDF-1.7\n%%EOF")],
        ], ['Accept' => 'application/json'])->assertCreated();
        $this->getJson("/api/v1/catalog/products/{$product->slug}")->assertJsonPath('data.datasheets.0.mime_type', 'application/pdf');

        foreach ([1, 2] as $_) {
            $this->actingAs($admin)->post('/admin/media', [
                'owner_type' => 'product', 'owner_id' => $product->id, 'collection' => 'gallery', 'files' => [$this->jpegWithExif(600, 400)],
            ], ['Accept' => 'application/json'])->assertCreated();
        }
        [$a, $b] = $product->media()->where('collection', 'gallery')->pluck('id')->all();
        $this->actingAs($admin)->postJson('/admin/media/reorder', ['owner_type' => 'product', 'owner_id' => $product->id, 'ids' => [$b, $a]])->assertOk();
        $this->assertSame([$b, $a], $product->media()->where('collection', 'gallery')->pluck('id')->all());

        $this->actingAs($admin)->delete("/admin/media/{$a}")->assertRedirect();
        $this->assertDatabaseMissing('media', ['id' => $a]);
    }

    public function test_page_update_purifies_html_and_cannot_inject_section_keys(): void
    {
        $page = Page::where('slug', 'about')->firstOrFail();
        $sections = $page->sections;
        $sections['vision']['text'] = 'Updated <b>vision</b>';
        $sections['injected'] = ['evil' => 'x'];

        $this->actingAs($this->admin('editor'))->put("/admin/pages/{$page->slug}", [
            'nav_label' => 'About',
            'title' => 'About HMX Marine <script>x</script>',
            'body' => '<p onclick="steal()">Hello <a href="javascript:alert(1)">x</a><script>alert(1)</script><iframe src="//evil"></iframe></p>',
            'sections' => $sections,
            'robots_index' => '1',
            'is_published' => '1',
        ])->assertRedirect();

        $page->refresh();
        $this->assertSame('About HMX Marine x', $page->title);
        $this->assertStringNotContainsString('<script', $page->body);
        $this->assertStringNotContainsString('onclick', $page->body);
        $this->assertStringNotContainsString('javascript:', $page->body);
        $this->assertStringNotContainsString('<iframe', $page->body);
        $this->assertSame('Updated vision', $page->sections['vision']['text']);
        $this->assertArrayNotHasKey('injected', $page->sections);
        Queue::assertPushed(RevalidateFrontendJob::class, fn ($job) => in_array('page:about', $job->tags, true));
    }

    public function test_settings_normalise_whatsapp_number_and_trigger_revalidation(): void
    {
        $values = GlobalSetting::pluck('value', 'key')->all();
        $values['whatsapp_phone_number'] = '+971 56 817 7358';
        $values['whatsapp_enabled'] = '0';

        $this->actingAs($this->admin())->put('/admin/settings', ['settings' => $values])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('971568177358', GlobalSetting::get('whatsapp_phone_number'));
        $this->assertFalse(GlobalSetting::get('whatsapp_enabled'));
        Queue::assertPushed(RevalidateFrontendJob::class, fn ($job) => in_array('settings', $job->tags, true));
    }

    public function test_revalidation_webhook_is_hmac_signed(): void
    {
        Http::fake(['next.test/*' => Http::response(['revalidated' => true])]);

        (new RevalidateFrontendJob(['page:home', 'settings']))->handle();

        Http::assertSent(function ($request) {
            $ts = $request->header('X-HMX-Timestamp')[0];
            $expected = hash_hmac('sha256', $ts.'.'.$request->body(), 'test-secret');

            return $request->url() === 'http://next.test/api/revalidate'
                && hash_equals($expected, $request->header('X-HMX-Signature')[0])
                && $request['tags'] === ['page:home', 'settings'];
        });
    }

    public function test_admin_screens_render(): void
    {
        $admin = $this->admin();
        $division = Division::firstOrFail();
        $service = Service::firstOrFail();
        $office = \App\Models\Office::firstOrFail();
        $post = \App\Models\BlogPost::firstOrFail();

        foreach ([
            '/admin', '/admin/pages', '/admin/pages/home/edit', '/admin/pages/services/edit',
            '/admin/posts', '/admin/posts/create', "/admin/posts/{$post->id}/edit",
            '/admin/divisions', "/admin/divisions/{$division->id}/edit",
            '/admin/services', '/admin/services/create', "/admin/services/{$service->id}/edit",
            '/admin/offices', '/admin/offices/create', "/admin/offices/{$office->id}/edit",
            '/admin/products', '/admin/products/create',
            '/admin/categories', '/admin/settings', '/admin/users', '/admin/users/create',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_service_crud_with_scope_rows(): void
    {
        $admin = $this->admin('editor');
        $division = Division::firstOrFail();

        $this->actingAs($admin)->post('/admin/services', [
            'division_id' => $division->id, 'track' => 'in_service', 'name' => 'Shore Connection Testing',
            'summary' => 'Testing of shore power connection boxes.',
            'scope' => [['title' => 'Phase rotation check', 'text' => ''], ['title' => '', 'text' => 'ignored']],
            'standards_text' => 'SOLAS Ch. II-1, <b>IEC 80005</b>',
            'is_active' => '1',
        ])->assertRedirect();

        $service = Service::where('slug', 'shore-connection-testing')->firstOrFail();
        $this->assertEquals([['title' => 'Phase rotation check', 'text' => null]], $service->scope);
        $this->assertSame(['SOLAS Ch. II-1', 'IEC 80005'], $service->standards);
        $this->getJson('/api/v1/services/shore-connection-testing')->assertOk();
    }
}

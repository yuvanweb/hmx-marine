<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Jobs\SendRfqNotificationsJob;
use App\Mail\RfqAlertMail;
use App\Mail\RfqReceivedMail;
use App\Models\Inquiry;
use App\Services\InquiryNotificationService;
use App\Services\InquiryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class RfqSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
        Storage::fake('local');
    }

    public function test_valid_rfq_creates_ticket_and_whatsapp_link(): void
    {
        Queue::fake();
        $year = now()->format('Y');

        $res = $this->postJson('/api/v1/inquiries', $this->rfqPayload())->assertCreated();

        $res->assertJsonPath('data.ticket_id', "HMX-{$year}-0001")
            ->assertJsonPath('data.urgency', '24/7 Urgent Port Call');
        $wa = $res->json('data.whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/971568177357?text=', $wa);
        $this->assertStringContainsString(rawurlencode("RFQ HMX-{$year}-0001"), $wa);
        $this->assertStringContainsString(rawurlencode('Vessel: MT Example Star (IMO 9074729)'), $wa);

        $inquiry = Inquiry::firstOrFail();
        $this->assertSame(InquiryStatus::NewRfq, $inquiry->status);
        $this->assertSame('9074729', $inquiry->imo_number);
        $this->assertSame('created', $inquiry->activities()->first()->type);
        Queue::assertPushed(SendRfqNotificationsJob::class);

        $this->postJson('/api/v1/inquiries', $this->rfqPayload(['email' => 'b@example.com']))->assertJsonPath('data.ticket_id', "HMX-{$year}-0002");
    }

    public function test_notifications_email_client_and_team_once(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/inquiries', $this->rfqPayload())->assertCreated();
        $inquiry = Inquiry::firstOrFail();

        Mail::assertSent(RfqAlertMail::class, fn ($m) => $m->hasTo('info@hmxmarine.com'));
        Mail::assertSent(RfqReceivedMail::class, fn ($m) => $m->hasTo('ce@example.com'));
        $this->assertNotNull($inquiry->fresh()->team_notified_at);
        $this->assertNotNull($inquiry->fresh()->client_notified_at);

        // A retried job must not send again.
        (new SendRfqNotificationsJob($inquiry->id))->handle(app(InquiryNotificationService::class), app(InquiryService::class));
        Mail::assertSentCount(2);
    }

    public function test_alert_email_renders_with_urgent_flag_and_escapes_client_input(): void
    {
        Queue::fake();
        $this->postJson('/api/v1/inquiries', $this->rfqPayload(['message' => 'Fault <script>alert(1)</script> on [link](http://evil.example)']))->assertCreated();

        $html = (new RfqAlertMail(Inquiry::firstOrFail()))->render();

        $this->assertStringContainsString('24/7 Urgent Port Call', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('href="http://evil.example"', $html);
    }

    public function test_validation_rejects_bad_imo_phone_and_category(): void
    {
        $this->postJson('/api/v1/inquiries', $this->rfqPayload([
            'imo_number' => '9074728',
            'phone' => 'call me',
            'category' => 'Free text',
            'role' => 'captain',
        ]))->assertUnprocessable()->assertJsonValidationErrors(['imo_number', 'phone', 'category', 'role']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_honeypot_and_too_fast_submissions_are_rejected(): void
    {
        $this->postJson('/api/v1/inquiries', $this->rfqPayload(['company_website' => 'http://spam.example']))->assertUnprocessable();
        $this->postJson('/api/v1/inquiries', $this->rfqPayload(['rendered_at' => now()->getTimestampMs()]))->assertUnprocessable();

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_rate_limit_blocks_burst_submissions(): void
    {
        Queue::fake();
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/v1/inquiries', $this->rfqPayload(['email' => "c{$i}@example.com"]))->assertCreated();
        }
        $this->postJson('/api/v1/inquiries', $this->rfqPayload())->assertStatus(429);
    }

    public function test_pdf_requisition_is_stored_privately_with_random_name(): void
    {
        Queue::fake();
        $pdf = UploadedFile::fake()->createWithContent('BOM list.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

        $this->post('/api/v1/inquiries', $this->rfqPayload(['attachment' => $pdf]), ['Accept' => 'application/json'])->assertCreated();

        $inquiry = Inquiry::firstOrFail();
        $this->assertSame('BOM list.pdf', $inquiry->attachment_original_name);
        $this->assertMatchesRegularExpression('#^rfq-attachments/\d{4}/\d{2}/[0-9a-f\-]{36}\.pdf$#', $inquiry->attachment_path);
        Storage::disk('local')->assertExists($inquiry->attachment_path);
    }

    public function test_disguised_and_macro_files_are_rejected(): void
    {
        $fakePdf = UploadedFile::fake()->createWithContent('requisition.pdf', "<?php system(\$_GET['c']); ?>");
        $this->post('/api/v1/inquiries', $this->rfqPayload(['attachment' => $fakePdf]), ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('attachment');

        $exe = UploadedFile::fake()->createWithContent('list.exe', 'MZ...');
        $this->post('/api/v1/inquiries', $this->rfqPayload(['attachment' => $exe]), ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('attachment');

        // A macro-enabled workbook renamed to .xlsx.
        $path = tempnam(sys_get_temp_dir(), 'xl');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<Types/>');
        $zip->addFromString('xl/workbook.xml', '<workbook/>');
        $zip->addFromString('xl/vbaProject.bin', 'macro');
        $zip->close();
        $xlsm = new UploadedFile($path, 'parts.xlsx', null, null, true);
        $this->post('/api/v1/inquiries', $this->rfqPayload(['attachment' => $xlsm]), ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('attachment');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_catalog_items_are_resolved_server_side(): void
    {
        Queue::fake();
        $cat = \App\Models\ProductCategory::create(['slug' => 'electrical', 'name' => 'Electrical', 'sort_order' => 1]);
        \App\Models\Product::create(['product_category_id' => $cat->id, 'slug' => 'marine-batteries', 'name' => 'Marine Batteries', 'summary' => 'Marine battery', 'is_active' => true]);
        \App\Models\Product::create(['product_category_id' => $cat->id, 'slug' => 'circuit-breakers', 'name' => 'Circuit Breakers', 'summary' => 'Circuit breaker', 'is_active' => true]);

        $this->postJson('/api/v1/inquiries', $this->rfqPayload([
            'category' => 'Marine Spare Parts Supply',
            'items' => [['product' => 'marine-batteries', 'qty' => 4], ['product' => 'circuit-breakers']],
        ]))->assertCreated();

        $inquiry = Inquiry::firstOrFail();
        $this->assertSame('catalog', $inquiry->source);
        $this->assertSame('Marine Batteries', $inquiry->items[0]['name']);
        $this->assertSame(4, $inquiry->items[0]['qty']);
        $this->assertSame(1, $inquiry->items[1]['qty']);

        $this->postJson('/api/v1/inquiries', $this->rfqPayload(['items' => [['product' => 'not-a-product']]]))
            ->assertUnprocessable()->assertJsonValidationErrors('items.0.product');
    }
}

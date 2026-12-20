<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CompanyStructureSeeder;
use Database\Seeders\GlobalSettingSeeder;
use Database\Seeders\OfficeSeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // No real network in tests: the Next.js revalidation webhook is faked, anything else fails loudly.
        Http::preventStrayRequests();
        Http::fake(['next.test/*' => Http::response(['revalidated' => true])]);
    }

    /** Seed HMX content (without the 11 MB brochure asset). */
    protected function seedHmx(): void
    {
        $this->seed([GlobalSettingSeeder::class, OfficeSeeder::class, CompanyStructureSeeder::class, PageSeeder::class, BlogPostSeeder::class, CatalogSeeder::class]);
    }

    protected function admin(string $role = 'admin', bool $active = true): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => $active]);
    }

    /** A valid RFQ payload; override any field. */
    protected function rfqPayload(array $overrides = []): array
    {
        return array_merge([
            'contact_name' => 'Rajesh Menon',
            'role' => 'chief_engineer',
            'company' => 'Gulf Tankers Ltd',
            'email' => 'ce@example.com',
            'phone' => '+971 50 123 4567',
            'vessel_name' => 'MT Example Star',
            'imo_number' => 'IMO 9074729', // valid check digit
            'port_of_call' => 'Jebel Ali',
            'eta' => now()->addDays(3)->toDateString(),
            'urgency' => 'urgent_port_call',
            'category' => 'Marine & Industrial Automation',
            'message' => 'Main switchboard earth fault alarm, need attendance before sailing.',
            'rendered_at' => now()->subSeconds(30)->getTimestampMs(),
        ], $overrides);
    }

    /** Real JPEG bytes with an injected EXIF (APP1) segment carrying a GPS-like marker. */
    protected function jpegWithExif(int $w = 1200, int $h = 800): UploadedFile
    {
        $im = imagecreatetruecolor($w, $h);
        imagefilledrectangle($im, 0, 0, $w, $h, imagecolorallocate($im, 11, 31, 58));
        ob_start();
        imagejpeg($im, null, 90);
        $jpeg = (string) ob_get_clean();

        $tiff = "MM\x00\x2A\x00\x00\x00\x08\x00\x00".'HMX-SECRET-GPS-25.0112N-55.0611E';
        $payload = "Exif\x00\x00".$tiff;
        $app1 = "\xFF\xE1".pack('n', strlen($payload) + 2).$payload;
        $bytes = substr($jpeg, 0, 2).$app1.substr($jpeg, 2);

        $path = tempnam(sys_get_temp_dir(), 'jpg');
        file_put_contents($path, $bytes);

        return new UploadedFile($path, 'onboard-switchboard.jpg', 'image/jpeg', null, true);
    }
}

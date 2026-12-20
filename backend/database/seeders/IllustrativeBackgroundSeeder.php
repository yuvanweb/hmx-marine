<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use App\Services\MediaService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Seeds each page's decorative background slots with illustrative imagery.
 */
class IllustrativeBackgroundSeeder extends Seeder
{
    private const BACKGROUNDS = [
        'home' => ['ship-at-sea', 'engine-control-room'],
        'about' => ['design-drawings', 'engineer-inspection'],
        'services' => ['switchboard-room', 'engine-control-room'],
        'ai-solutions' => ['bridge-console', 'engineer-inspection'],
        'blog' => ['engine-control-room'],
        'contact' => ['bridge-console'],
    ];

    public function run(MediaService $media): void
    {
        $dir = base_path('../docs/brand-assets/illustrative');

        foreach (self::BACKGROUNDS as $slug => $files) {
            $page = Page::where('slug', $slug)->first();
            if ($page === null || $page->media()->where('collection', 'background')->exists()) {
                continue;
            }

            foreach ($files as $name) {
                $source = "{$dir}/{$name}.jpg";
                if (! is_file($source)) {
                    $this->command?->warn("Missing {$source} — skipped.");

                    continue;
                }

                $tmp = tempnam(sys_get_temp_dir(), 'hmx');
                copy($source, $tmp);
                $media->storeImage(
                    new UploadedFile($tmp, "{$name}.jpg", 'image/jpeg', null, true),
                    $page,
                    'background',
                    '',
                    'Illustrative imagery',
                );
                @unlink($tmp);
            }
        }
    }
}

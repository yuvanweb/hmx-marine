<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use App\Services\MediaService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Seeds each page's decorative background slots with the illustrative imagery
 * from the shipbuilding brochure (docs/brand-assets/illustrative). They are
 * captioned "Illustrative imagery" and are never presented as HMX project photos;
 * editors replace them from Admin → Pages → Photos & Files.
 */
class IllustrativeBackgroundSeeder extends Seeder
{
    /** page slug => [header band, call-to-action band, feature band] */
    private const BACKGROUNDS = [
        'home' => ['ship-at-sea', 'engine-control-room'],
        'about' => ['design-drawings', 'engineer-inspection'],
        'electrical-automation' => ['switchboard-room', 'engine-control-room', 'newbuild-dry-dock'],
        'vessel-inspection' => ['engineer-inspection', 'bridge-console'],
        'spare-parts-stores' => ['pipework-valves', 'ship-at-sea'],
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

                // The pipeline stores its own re-encoded copy; work from a temp file.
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

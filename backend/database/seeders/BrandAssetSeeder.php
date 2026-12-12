<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use App\Services\MediaService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Attaches the official shipbuilding brochure (docs/brand-assets) to the
 * Electrical & Automation page as its download, through the normal media pipeline.
 */
class BrandAssetSeeder extends Seeder
{
    public function run(MediaService $media): void
    {
        $source = base_path('../docs/brand-assets/HMX_Marine_Shipbuilding_Brochure_Updated.pdf');
        $page = Page::where('slug', 'electrical-automation')->first();

        if ($page === null || ! is_file($source)) {
            $this->command?->warn('Brochure PDF or electrical page not found — skipped.');

            return;
        }

        if ($page->media()->where('collection', 'downloads')->exists()) {
            return;
        }

        // Copy to a temp file: the pipeline stores its own randomly-named copy.
        $tmp = tempnam(sys_get_temp_dir(), 'hmx');
        copy($source, $tmp);

        $media->storeDocument(
            new UploadedFile($tmp, 'HMX_Marine_Shipbuilding_Brochure.pdf', 'application/pdf', null, true),
            $page,
            'downloads',
            'HMX Marine — Shipbuilding Electrical & Automation Brochure (PDF)',
        );

        @unlink($tmp);
    }
}

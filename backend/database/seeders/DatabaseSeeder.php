<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GlobalSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Idempotent: every seeder uses updateOrCreate, so re-running refreshes content
     * without duplicating rows or touching CRM inquiries.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            GlobalSettingSeeder::class,
            CompanyStructureSeeder::class,
            PageSeeder::class,
            CatalogSeeder::class,
            BrandAssetSeeder::class,
            IllustrativeBackgroundSeeder::class,
        ]);

        GlobalSetting::flushCache();
    }
}

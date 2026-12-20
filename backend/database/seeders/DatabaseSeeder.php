<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GlobalSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the database exclusively with hmx-content.pdf content
     * and removes legacy CMS/catalog content without touching CRM inquiries or users.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            GlobalSettingSeeder::class,
            OfficeSeeder::class,
            CompanyStructureSeeder::class,
            PageSeeder::class,
            BlogPostSeeder::class,
            CatalogSeeder::class,
            IllustrativeBackgroundSeeder::class,
        ]);

        GlobalSetting::flushCache();
    }
}

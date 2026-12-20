<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

/**
 * Purges legacy product catalog items that are outside hmx-content.pdf.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->delete();
        ProductCategory::query()->delete();
    }
}

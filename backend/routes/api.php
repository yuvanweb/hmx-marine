<?php

use App\Http\Controllers\Api\V1\BlogController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\ContentController;
use App\Http\Controllers\Api\V1\InquiryController;
use Illuminate\Support\Facades\Route;

/*
| Public, versioned, read-mostly API consumed by the Next.js site.
| Rate-limited by the 'api' limiter (bootstrap/app.php); RFQ intake has its own.
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('site', [ContentController::class, 'site'])->name('site');
    Route::get('pages/{slug}', [ContentController::class, 'page'])->where('slug', '[a-z0-9\-]+')->name('pages.show');
    Route::get('services', [ContentController::class, 'services'])->name('services.index');
    Route::get('services/{slug}', [ContentController::class, 'service'])->where('slug', '[a-z0-9\-]+')->name('services.show');
    Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('blog.show');
    Route::get('sitemap', [ContentController::class, 'sitemap'])->name('sitemap');

    Route::get('catalog/categories', [CatalogController::class, 'categories'])->name('catalog.categories');
    Route::get('catalog/products', [CatalogController::class, 'products'])->name('catalog.products');
    Route::get('catalog/products/{slug}', [CatalogController::class, 'product'])->where('slug', '[a-z0-9\-]+')->name('catalog.products.show');

    Route::get('rfq/options', [ContentController::class, 'rfqOptions'])->name('rfq.options');
    Route::post('inquiries', [InquiryController::class, 'store'])->middleware('throttle:rfq')->name('inquiries.store');
});

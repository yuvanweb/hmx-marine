<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// The public site is the Next.js app; the backend root just points there.
Route::get('/', fn () => redirect()->away(config('hmx.frontend_url')));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        // Vessel RFQ CRM
        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::post('inquiries/{inquiry}/notes', [InquiryController::class, 'storeNote'])->name('inquiries.notes');
        Route::patch('inquiries/{inquiry}/assign', [InquiryController::class, 'assign'])->name('inquiries.assign');
        Route::get('inquiries/{inquiry}/whatsapp', [InquiryController::class, 'whatsapp'])->name('inquiries.whatsapp');
        Route::get('inquiries/{inquiry}/attachment', [InquiryController::class, 'attachment'])->name('inquiries.attachment');
        Route::delete('inquiries/{inquiry}', [InquiryController::class, 'destroy'])->middleware('admin:admin')->name('inquiries.destroy');

        // CMS
        Route::get('pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::post('pages/{page}/toggle-publish', [PageController::class, 'togglePublish'])->name('pages.toggle-publish');

        Route::post('posts/toggle-blog', [BlogPostController::class, 'toggleBlogPage'])->name('posts.toggle-blog');
        Route::post('posts/{post}/toggle-publish', [BlogPostController::class, 'togglePublish'])->name('posts.toggle-publish');
        Route::resource('posts', BlogPostController::class)->except('show');

        Route::resource('divisions', DivisionController::class)->only(['index', 'edit', 'update']);
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('offices', OfficeController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Media
        Route::post('media', [MediaController::class, 'store'])->middleware('throttle:admin-upload')->name('media.store');
        Route::post('media/reorder', [MediaController::class, 'reorder'])->name('media.reorder');
        Route::patch('media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Administration
        Route::middleware('admin:admin')->group(function () {
            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
            Route::resource('users', UserController::class)->except(['show', 'destroy']);
        });
    });
});

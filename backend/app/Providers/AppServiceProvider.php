<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\Division;
use App\Models\Inquiry;
use App\Models\Media;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Services\NextRevalidationService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // One collector per request/command so many saves become one webhook.
        $this->app->singleton(NextRevalidationService::class);
        $this->app->singleton(ImageManager::class, fn () => ImageManager::gd());
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        // Fixed aliases: media uploads name their owner by alias, never by class name.
        Relation::enforceMorphMap([
            'page' => Page::class,
            'division' => Division::class,
            'service' => Service::class,
            'post' => BlogPost::class,
            'product' => Product::class,
            'product_category' => ProductCategory::class,
            'inquiry' => Inquiry::class,
        ]);

        Route::model('category', ProductCategory::class);
        Route::model('media', Media::class);

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));

        // Public RFQ submissions: short burst + daily ceiling per IP.
        RateLimiter::for('rfq', fn (Request $request) => [
            Limit::perMinute(3)->by('rfq-min:'.$request->ip()),
            Limit::perDay(20)->by('rfq-day:'.$request->ip()),
        ]);

        // Admin login: per account+IP and per IP, to slow both targeted and spray attacks.
        RateLimiter::for('admin-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                Limit::perMinute(5)->by('login:'.$email.'|'.$request->ip()),
                Limit::perMinute(20)->by('login-ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('admin-upload', fn (Request $request) => Limit::perMinute(60)->by('upload:'.($request->user()?->id ?? $request->ip())));
    }
}

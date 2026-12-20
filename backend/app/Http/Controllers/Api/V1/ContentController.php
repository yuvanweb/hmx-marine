<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Http\Resources\ServiceResource;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Services\PageContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContentController extends Controller
{
    public function __construct(private readonly PageContentService $content) {}

    /** Global layout data: settings (incl. WhatsApp widget), navigation, divisions, compliance. */
    public function site(): JsonResponse
    {
        return response()->json(['data' => $this->content->site()]);
    }

    public function page(string $slug): JsonResponse
    {
        $page = Page::published()->where('slug', $slug)->with(['hero', 'backgrounds', 'gallery', 'documents', 'media'])->firstOrFail();

        return response()->json([
            'data' => (new PageResource($page))->resolve(),
            'related' => $this->content->related($page),
        ]);
    }

    public function services(): AnonymousResourceCollection
    {
        $query = Service::active()->with(['division', 'hero']);
        if (in_array(request('track'), array_keys(Service::TRACKS), true)) {
            $query->where('track', request('track'));
        }

        return ServiceResource::collection($query->get());
    }

    public function service(string $slug): ServiceResource
    {
        return new ServiceResource(
            Service::active()->where('slug', $slug)->with(['division', 'hero', 'gallery'])->firstOrFail()
        );
    }

    /** Everything Next.js app/sitemap.ts needs. */
    public function sitemap(): JsonResponse
    {
        $pages = Page::published()->where('robots_index', true)->orderBy('sort_order')->get(['route_path', 'updated_at']);

        return response()->json(['data' => [
            'pages' => $pages->map(fn (Page $p) => ['path' => $p->route_path, 'updated_at' => $p->updated_at?->toIso8601String()]),
            'catalog_updated_at' => Product::where('is_active', true)->max('updated_at'),
            'services_updated_at' => Service::where('is_active', true)->max('updated_at'),
        ]]);
    }

    public function rfqOptions(): JsonResponse
    {
        return response()->json(['data' => $this->content->rfqOptions()]);
    }
}

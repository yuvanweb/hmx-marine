<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogPostResource;
use App\Models\BlogPost;
use App\Models\GlobalSetting;
use App\Models\Page;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        $this->ensureBlogEnabled();

        $query = BlogPost::published()->with(['hero']);

        if ($category = trim((string) request('category', ''))) {
            $query->where('category', $category);
        }

        if ($q = trim((string) request('q', ''))) {
            $query->where(function ($sub) use ($q): void {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%");
            });
        }

        $posts = $query->get();
        $categories = BlogPost::published()
            ->reorder('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->values();

        return response()->json([
            'data' => BlogPostResource::collection($posts)->resolve(),
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $this->ensureBlogEnabled();

        $post = BlogPost::published()
            ->where('slug', $slug)
            ->with(['hero', 'gallery'])
            ->firstOrFail();

        $related = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->with(['hero'])
            ->limit(3)
            ->get();

        return response()->json([
            'data' => (new BlogPostResource($post))->resolve(),
            'related' => BlogPostResource::collection($related)->resolve(),
        ]);
    }

    private function ensureBlogEnabled(): void
    {
        $enabled = (bool) (GlobalSetting::allTyped()['blog_enabled'] ?? true);
        $pagePublished = Page::where('slug', 'blog')->where('is_published', true)->exists();

        if (! $enabled || ! $pagePublished) {
            abort(404, 'Blog is currently disabled.');
        }
    }
}


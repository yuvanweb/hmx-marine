<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\GlobalSetting;
use App\Models\Page;
use App\Services\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::withCount('media')->orderByDesc('published_at')->orderByDesc('id');

        if ($status = $request->string('status')->toString()) {
            $query->where('is_published', $status === 'published');
        }

        if ($q = trim($request->string('q')->toString())) {
            $query->where(function ($sub) use ($q): void {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%");
            });
        }

        $blogEnabled = (bool) (GlobalSetting::allTyped()['blog_enabled'] ?? true);

        return view('admin.posts.index', [
            'posts' => $query->paginate(20)->withQueryString(),
            'blogEnabled' => $blogEnabled,
            'filters' => $request->only(['status', 'q']),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new BlogPost([
                'is_published' => true,
                'reading_minutes' => 3,
                'author_name' => auth()->user()?->name ?? 'HMX Engineering Team',
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(Request $request, HtmlSanitizer $html): RedirectResponse
    {
        $post = BlogPost::create($this->validated($request, $html));

        return redirect()->route('admin.posts.edit', $post)->with('status', "Post “{$post->title}” created.");
    }

    public function edit(BlogPost $post): View
    {
        $post->load('media');

        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, BlogPost $post, HtmlSanitizer $html): RedirectResponse
    {
        $post->update($this->validated($request, $html, $post));

        return redirect()->route('admin.posts.edit', $post)->with('status', "Post “{$post->title}” saved.");
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Post deleted.');
    }

    public function togglePublish(BlogPost $post): RedirectResponse
    {
        $post->update([
            'is_published' => ! $post->is_published,
            'published_at' => $post->published_at ?? now(),
        ]);

        return back()->with('status', $post->is_published ? "“{$post->title}” published." : "“{$post->title}” moved to draft.");
    }

    public function toggleBlogPage(): RedirectResponse
    {
        $setting = GlobalSetting::firstOrCreate(
            ['key' => 'blog_enabled'],
            ['value' => '1', 'type' => 'bool', 'group' => 'features', 'label' => 'Enable Blog page & menu link', 'sort_order' => 20]
        );

        $next = ! ((string) $setting->value === '1');
        $setting->value = $next ? '1' : '0';
        $setting->save();

        if ($page = Page::where('slug', 'blog')->first()) {
            $page->update(['is_published' => $next]);
        }

        GlobalSetting::flushCache();

        return back()->with('status', $next ? 'Blog page is now enabled in the website menu.' : 'Blog page is now disabled and hidden from the menu.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, HtmlSanitizer $html, ?BlogPost $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9\-]+$/', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:60000'],
            'author_name' => ['nullable', 'string', 'max:100'],
            'reading_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
        ]);

        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = Str::slug($data['title']);
        }

        return [
            'title' => $html->plain($data['title']),
            'slug' => $slug,
            'category' => $html->plain($data['category'] ?? null),
            'excerpt' => $html->plain($data['excerpt'] ?? null),
            'body' => $html->clean($data['body'] ?? null),
            'author_name' => $html->plain($data['author_name'] ?? null),
            'reading_minutes' => (int) ($data['reading_minutes'] ?? 3),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'published_at' => $data['published_at'] ?? ($post?->published_at ?? now()),
            'meta_title' => $html->plain($data['meta_title'] ?? null),
            'meta_description' => $html->plain($data['meta_description'] ?? null),
        ];
    }
}


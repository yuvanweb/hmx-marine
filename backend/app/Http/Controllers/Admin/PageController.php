<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\HtmlSanitizer;
use App\Services\SectionsNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::withCount('media')->orderBy('sort_order')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        $page->load('media');

        return view('admin.pages.edit', ['page' => $page]);
    }

    public function update(UpdatePageRequest $request, Page $page, HtmlSanitizer $html, SectionsNormalizer $sections): RedirectResponse
    {
        $data = $request->validated();

        $page->update([
            'nav_label' => $html->plain($data['nav_label']),
            'eyebrow' => $html->plain($data['eyebrow'] ?? null),
            'title' => $html->plain($data['title']),
            'lead' => $html->plain($data['lead'] ?? null),
            'body' => $html->clean($data['body'] ?? null),
            'sections' => $sections->normalize($page->sections ?? [], $data['sections'] ?? []),
            'meta_title' => $html->plain($data['meta_title'] ?? null),
            'meta_description' => $html->plain($data['meta_description'] ?? null),
            'canonical_url' => $data['canonical_url'] ?? null,
            'robots_index' => $data['robots_index'],
            'is_published' => $data['is_published'],
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', "“{$page->nav_label}” saved — the public page will refresh shortly.");
    }

    public function togglePublish(Page $page): RedirectResponse
    {
        $page->update(['is_published' => ! $page->is_published]);

        if ($page->slug === 'blog') {
            \App\Models\GlobalSetting::where('key', 'blog_enabled')->update(['value' => $page->is_published ? '1' : '0']);
            \App\Models\GlobalSetting::flushCache();
        }

        return back()->with('status', $page->is_published ? "“{$page->nav_label}” is now published." : "“{$page->nav_label}” is now hidden from the menu.");
    }
}

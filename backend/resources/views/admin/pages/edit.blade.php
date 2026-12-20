@php
    $siteUrl = rtrim((string) \App\Models\GlobalSetting::get('site_url', 'https://hmxmarine.com'), '/');
    $collections = [
        'hero' => 'Hero image (LCP — shown at the top of the page)',
        'background' => 'Background images — 1st: page header band · 2nd: call-to-action / Quick RFQ band (decorative, shown under a navy overlay)',
    ];
    if ($page->slug === 'about') {
        $collections['section_overview'] = 'Company Overview photo (beside overview text)';
        $collections['section_vision'] = 'Our Vision (01) card photo';
        $collections['section_mission'] = 'Our Mission (02) card photo';
    } elseif ($page->slug === 'ai-solutions') {
        $collections['section_ai_showcase'] = 'AI Telemetry & Vision showcase photo';
    } elseif ($page->slug === 'contact') {
        $collections['section_port_desk'] = '24/7 Port Desk sidebar photo';
    }
    $collections['gallery'] = 'Photo gallery';
    if (in_array($page->slug, ['electrical-automation', 'vessel-inspection'], true)) {
        $collections['downloads'] = $page->slug === 'vessel-inspection' ? 'Downloads — inspection checklist PDF' : 'Downloads — shipbuilding brochure PDF';
    }
@endphp
<x-admin.layout :title="'Edit page: '.$page->nav_label" eyebrow="Pages">
    <x-slot:actions>
        <a href="{{ config('hmx.frontend_url').$page->route_path }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">View live page</a>
    </x-slot:actions>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_440px]">
        <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-6">
            @csrf @method('PUT')

            <section class="card">
                <div class="card-head"><h2>Header &amp; copy</h2><code class="text-[12px] text-steel">{{ $page->route_path }}</code></div>
                <div class="card-body grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="nav_label" label="Navigation label" :value="$page->nav_label" max="60" required />
                    <x-admin.field name="eyebrow" label="Eyebrow" :value="$page->eyebrow" max="120" />
                    <x-admin.field class="sm:col-span-2" name="title" label="Page heading (H1)" :value="$page->title" max="150" required help="The single H1 for this page — include the main search phrase." />
                    <x-admin.field class="sm:col-span-2" name="lead" label="Lead paragraph" type="textarea" rows="3" :value="$page->lead" max="1000" />
                    <x-admin.field class="sm:col-span-2" name="body" label="Body (rich text, optional)" type="richtext" rows="8" :value="$page->body"
                        help="Allowed: paragraphs, h2–h4, bold, italic, lists, links, blockquotes. Everything else is removed on save." />
                </div>
            </section>

            @if (! empty($page->sections))
                <div class="space-y-4">
                    <h2 class="text-lg">Page sections</h2>
                    @include('admin.pages._section-fields', ['data' => $page->sections, 'prefix' => 'sections', 'depth' => 0])
                </div>
            @endif

            <section class="card">
                <div class="card-head"><h2>Search engine (SEO)</h2></div>
                <div class="card-body grid gap-4">
                    <x-admin.field name="meta_title" label="Meta title" :value="$page->meta_title" max="70" help="Aim for 50–60 characters." />
                    <x-admin.field name="meta_description" label="Meta description" type="textarea" rows="2" :value="$page->meta_description" max="170" help="Aim for 140–160 characters." />
                    <x-admin.field name="canonical_url" label="Canonical URL" type="url" :value="$page->canonical_url" :placeholder="$siteUrl.($page->route_path === '/' ? '' : $page->route_path)" help="Leave blank to use the page’s own URL." />
                    <div class="flex flex-wrap gap-6">
                        <x-admin.field name="robots_index" label="Allow search engines to index this page" type="checkbox" :value="$page->robots_index" />
                        <x-admin.field name="is_published" label="Published" type="checkbox" :value="$page->is_published" />
                    </div>
                    {{-- Search result preview --}}
                    <div class="border border-hairline bg-surface p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-steel">Search result preview</p>
                        <p class="mt-2 truncate text-[13px] text-steel">{{ $siteUrl }}{{ $page->route_path === '/' ? '' : $page->route_path }}</p>
                        <p class="truncate text-[18px] text-[#1a0dab]">{{ $page->meta_title ?: $page->title }}</p>
                        <p class="line-clamp-2 text-[13px] text-slate">{{ $page->meta_description }}</p>
                    </div>
                </div>
            </section>

            <div class="sticky bottom-0 -mx-4 flex justify-end gap-3 border-t border-rule bg-white/95 px-4 py-3 sm:-mx-8 sm:px-8">
                <button class="btn btn-signal">Save page</button>
            </div>
        </form>

        <div class="space-y-6">
            <x-admin.media-manager :owner="$page" type="page" :collections="$collections" />
        </div>
    </div>
</x-admin.layout>

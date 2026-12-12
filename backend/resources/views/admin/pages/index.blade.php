<x-admin.layout title="Pages" eyebrow="Content">
    <p class="mb-4 max-w-3xl text-steel">The public website has six fixed pages. Edit headings, copy, structured sections, SEO fields and photos here — changes are pushed to the live site automatically.</p>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Page</th><th>URL</th><th>H1</th><th>Meta title</th><th>Files</th><th>State</th><th></th></tr></thead>
            <tbody>
            @foreach ($pages as $p)
                <tr>
                    <td class="font-semibold text-navy">{{ $p->nav_label }}</td>
                    <td class="text-steel"><code>{{ $p->route_path }}</code></td>
                    <td class="max-w-xs">{{ $p->title }}</td>
                    <td class="max-w-xs text-steel">
                        {{ $p->meta_title ?: '—' }}
                        @if (mb_strlen((string) $p->meta_title) > 60)<span class="badge badge-muted ml-1">{{ mb_strlen($p->meta_title) }} chars</span>@endif
                    </td>
                    <td class="tabular-nums">{{ $p->media_count }}</td>
                    <td>@if ($p->is_published)<span class="badge badge-ok">Published</span>@else<span class="badge badge-muted">Hidden</span>@endif
                        @unless ($p->robots_index)<span class="badge badge-muted">noindex</span>@endunless</td>
                    <td class="text-right"><a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-admin.layout>

<x-admin.layout title="Blog Posts" eyebrow="Content">
    <x-slot:actions>
        <form method="POST" action="{{ route('admin.posts.toggle-blog') }}">
            @csrf
            <button type="submit" class="btn {{ $blogEnabled ? 'btn-ghost' : 'btn-signal' }}">
                {{ $blogEnabled ? 'Disable Blog Page' : 'Enable Blog Page' }}
            </button>
        </form>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-signal">New post</a>
    </x-slot:actions>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border border-hairline bg-white px-4 py-3">
        <div class="flex items-center gap-3">
            <span class="badge {{ $blogEnabled ? 'badge-ok' : 'badge-muted' }}">
                {{ $blogEnabled ? 'Blog Page Enabled' : 'Blog Page Disabled' }}
            </span>
            <p class="text-[13px] text-steel">
                {{ $blogEnabled ? 'The /blog page is visible in the public navigation menu.' : 'The /blog page is hidden from the public menu and returns 404.' }}
            </p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title or category…" class="input w-56">
            <select name="status" class="input w-36">
                <option value="">All states</option>
                <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
                <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
            </select>
            <button class="btn btn-navy btn-sm">Filter</button>
        </form>
    </div>

    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Published</th>
                <th>Photos</th>
                <th>State</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-navy hover:underline">{{ $post->title }}</a>
                        @if ($post->is_featured)<span class="badge badge-muted ml-1">Featured</span>@endif
                        @if ($post->excerpt)<br><span class="text-[12px] text-steel">{{ \Illuminate\Support\Str::limit($post->excerpt, 85) }}</span>@endif
                    </td>
                    <td class="text-steel">{{ $post->category ?: '—' }}</td>
                    <td class="text-steel">{{ $post->author_name ?: '—' }}</td>
                    <td class="whitespace-nowrap text-steel">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="tabular-nums">{{ $post->media_count }}</td>
                    <td class="whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.posts.toggle-publish', $post) }}" class="inline">
                            @csrf
                            <button type="submit" class="badge {{ $post->is_published ? 'badge-ok' : 'badge-muted' }}" title="Click to toggle publish state">
                                {{ $post->is_published ? 'Published' : 'Draft' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-right">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-ghost btn-sm">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-steel">No blog posts yet. Click “New post” to write your first article.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($posts->hasPages())
        <div class="mt-4">{{ $posts->links() }}</div>
    @endif
</x-admin.layout>


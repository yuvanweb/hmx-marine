@php $editing = $post->exists; @endphp
<x-admin.layout :title="$editing ? 'Edit post: '.$post->title : 'New blog post'" eyebrow="Blog">
    <x-slot:actions>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Back to posts</a>
    </x-slot:actions>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_420px]">
        <div class="space-y-6">
            <form method="POST" action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="space-y-6">
                @csrf
                @if ($editing) @method('PUT') @endif

                <section class="card">
                    <div class="card-head"><h2>Article</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field class="sm:col-span-2" name="title" label="Title" :value="$post->title" max="180" required />
                        <x-admin.field name="slug" label="URL slug" :value="$post->slug" max="150" help="Generated from the title if left blank." />
                        <x-admin.field name="category" label="Category" :value="$post->category" max="80" placeholder="e.g. Marine & Industrial Automation, AI Solutions" />
                        <x-admin.field name="author_name" label="Author" :value="$post->author_name" max="100" />
                        <x-admin.field name="reading_minutes" label="Reading time (min)" type="number" :value="$post->reading_minutes ?? 3" />
                        <x-admin.field class="sm:col-span-2" name="excerpt" label="Excerpt" type="textarea" rows="3" :value="$post->excerpt" max="600" />
                        <x-admin.field class="sm:col-span-2" name="body" label="Article content" type="richtext" rows="12" :value="$post->body"
                            help="Use the formatting toolbar or switch to HTML source. Content is sanitized automatically on save." />
                    </div>
                </section>

                <section class="card">
                    <div class="card-head"><h2>Publishing &amp; SEO</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="published_at" label="Publish date &amp; time" type="datetime-local"
                            :value="$post->published_at?->format('Y-m-d\TH:i')" />
                        <div class="flex flex-col justify-end gap-2">
                            <x-admin.field name="is_published" label="Published (visible on /blog)" type="checkbox" :value="$post->is_published" />
                            <x-admin.field name="is_featured" label="Feature at top of Blog" type="checkbox" :value="$post->is_featured" />
                        </div>
                        <x-admin.field class="sm:col-span-2" name="meta_title" label="Meta title" :value="$post->meta_title" max="70" />
                        <x-admin.field class="sm:col-span-2" name="meta_description" label="Meta description" type="textarea" rows="2" :value="$post->meta_description" max="170" />
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-signal">{{ $editing ? 'Save post' : 'Create post' }}</button>
                </div>
            </form>

            @if ($editing)
                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="Delete “{{ $post->title }}” and its photos?">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger">Delete post</button>
                </form>
            @endif
        </div>

        <div>
            @if ($editing)
                <x-admin.media-manager :owner="$post" type="post" :collections="['hero' => 'Cover photo', 'gallery' => 'Article gallery']" />
            @else
                <div class="card card-body text-steel">Save the post first, then upload a cover photo and gallery images.</div>
            @endif
        </div>
    </div>
</x-admin.layout>


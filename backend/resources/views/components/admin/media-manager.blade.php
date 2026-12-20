@props(['owner', 'type', 'collections'])
{{--
    Media manager for any CMS owner.
    $collections: collection => label, e.g. ['hero' => 'Hero image', 'gallery' => 'Photo gallery'].
--}}
@php
    $kinds = \App\Http\Requests\Admin\MediaUploadRequest::COLLECTIONS;
    $media = $owner->relationLoaded('media') ? $owner->media : $owner->media()->get();
@endphp
<section class="card @container" aria-labelledby="media-{{ $type }}-{{ $owner->id }}">
    <div class="card-head">
        <h2 id="media-{{ $type }}-{{ $owner->id }}">Photos &amp; Files</h2>
        <span class="text-[12px] text-steel">Images are converted to WebP, resized and stripped of EXIF / GPS data.</span>
    </div>
    <div class="divide-y divide-hairline">
        @foreach ($collections as $collection => $label)
            @php
                $kind = $kinds[$collection];
                $items = $media->where('collection', $collection)->sortBy('sort_order')->values();
                $multiple = $collection !== 'hero' && ! str_starts_with($collection, 'section_');
            @endphp
            <div class="card-body">
                <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="text-[15px]">{{ $label }}</h3>
                    <span class="text-[12px] text-steel">
                        @if ($kind === 'image')
                            JPEG, PNG or WebP · max {{ (int) (config('hmx.media.image_max_kb') / 1024) }} MB{{ $multiple ? ' · drag to reorder' : ' · uploading replaces the current image' }}
                        @else
                            PDF · max {{ (int) (config('hmx.media.document_max_kb') / 1024) }} MB
                        @endif
                    </span>
                </div>

                @if ($items->isNotEmpty())
                    <ul class="mb-4 grid grid-cols-1 gap-3 {{ $kind === 'image' ? '@md:grid-cols-2 @3xl:grid-cols-3' : '' }}" @if ($multiple && $kind === 'image') data-sortable data-reorder-url="{{ route('admin.media.reorder') }}" data-owner-type="{{ $type }}" data-owner-id="{{ $owner->id }}" @endif>
                        @foreach ($items as $m)
                            <li class="border border-hairline bg-white" data-media-id="{{ $m->id }}">
                                @if ($m->isImage())
                                    <div class="relative aspect-[16/10] cursor-grab overflow-hidden bg-surface">
                                        <img src="{{ $m->variantUrls()[480] ?? $m->url() }}" alt="{{ $m->alt }}" loading="lazy" class="h-full w-full object-cover">
                                        <span class="absolute left-2 top-2 bg-navy/85 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $m->width }}×{{ $m->height }} · {{ number_format($m->size_bytes / 1024) }} KB</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-3 bg-surface px-3 py-4">
                                        <span class="border border-navy px-1.5 py-0.5 text-[11px] font-bold text-navy">PDF</span>
                                        <a href="{{ $m->url() }}" target="_blank" rel="noopener noreferrer" class="truncate text-[13px] font-medium text-ink hover:underline">{{ $m->original_name }}</a>
                                        <span class="ml-auto text-[11px] text-steel">{{ number_format($m->size_bytes / 1024) }} KB</span>
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('admin.media.update', $m) }}" class="space-y-2 p-3">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="alt-{{ $m->id }}">{{ $kind === 'image' ? 'Alt text' : 'Title' }}</label>
                                    <input id="alt-{{ $m->id }}" name="alt" value="{{ $m->alt }}" maxlength="250" class="input py-1.5 text-[13px]" placeholder="{{ $kind === 'image' ? 'Alt text — describe the photo (required for SEO)' : 'Download title' }}">
                                    @if ($kind === 'image')
                                        <label class="sr-only" for="cap-{{ $m->id }}">Caption</label>
                                        <input id="cap-{{ $m->id }}" name="caption" value="{{ $m->caption }}" maxlength="250" class="input py-1.5 text-[13px]" placeholder="Caption (optional)">
                                    @endif
                                    <div class="flex items-center justify-between gap-2">
                                        <button class="btn btn-ghost btn-sm">Save</button>
                                        @if ($kind === 'image' && blank($m->alt))<span class="text-[11px] font-semibold text-ink">Missing alt text</span>@endif
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('admin.media.destroy', $m) }}" class="border-t border-hairline px-3 py-2 text-right" data-confirm="Delete this file permanently?">
                                    @csrf @method('DELETE')
                                    <button class="text-[12px] font-semibold text-alert hover:underline">Delete</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                    @if ($multiple && $kind === 'image')<p class="-mt-2 mb-3 text-[12px] text-steel" data-sort-status aria-live="polite"></p>@endif
                @endif

                <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" data-uploader class="space-y-2">
                    @csrf
                    <input type="hidden" name="owner_type" value="{{ $type }}">
                    <input type="hidden" name="owner_id" value="{{ $owner->id }}">
                    <input type="hidden" name="collection" value="{{ $collection }}">
                    <div class="dropzone hidden" data-dropzone tabindex="0" role="button" aria-label="Upload {{ strtolower($label) }}">
                        <span class="text-[13px] font-semibold text-navy">Drop {{ $kind === 'image' ? ($multiple ? 'photos' : 'a photo') : 'PDF files' }} here or click to browse</span>
                        <span class="text-[12px]">{{ $multiple ? 'Multiple files allowed' : 'Single image' }}</span>
                    </div>
                    <input type="file" name="files[]" class="block text-[12px]" data-file-input @if ($multiple) multiple @endif
                        accept="{{ $kind === 'image' ? 'image/jpeg,image/png,image/webp' : 'application/pdf' }}">
                    <div class="flex items-center gap-3">
                        <input name="alt" maxlength="250" class="input py-1.5 text-[13px]" placeholder="{{ $kind === 'image' ? 'Alt text applied to these uploads (optional)' : 'Download title (optional)' }}">
                        <button class="btn btn-navy btn-sm shrink-0" data-nojs-submit>Upload</button>
                    </div>
                    <p class="text-[12px] text-steel" data-upload-status aria-live="polite"></p>
                </form>
            </div>
        @endforeach
    </div>
</section>

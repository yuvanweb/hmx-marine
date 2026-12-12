@php
    $editing = $service->exists;
    $scopeRows = old('scope', $service->scope ?? []);
@endphp
<x-admin.layout :title="$editing ? 'Edit service: '.$service->name : 'Add service'" eyebrow="Services">
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_440px]">
        <div class="space-y-6">
            <form method="POST" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-6">
                @csrf
                @if ($editing) @method('PUT') @endif

                <section class="card">
                    <div class="card-head"><h2>Service</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="division_id" label="Division" type="select" :value="$service->division_id" required
                            :options="$divisions->mapWithKeys(fn ($d) => [$d->id => $d->code.' — '.$d->name])->all()" />
                        <x-admin.field name="track" label="Track" type="select" :value="$service->track" :options="\App\Models\Service::TRACKS"
                            help="Newbuild services show under “Newbuild Projects” on the Electrical page." />
                        <x-admin.field name="name" label="Name" :value="$service->name" max="150" required />
                        <x-admin.field name="slug" label="URL slug" :value="$service->slug" max="120" help="Generated from the name if left blank." />
                        <x-admin.field name="headline" label="Headline" :value="$service->headline" max="150" placeholder="e.g. Prove the systems before delivery." />
                        <x-admin.field name="system_group" label="System group" :value="$service->system_group" max="80" placeholder="e.g. Engine Room, Switchboards & Power" />
                        <x-admin.field class="sm:col-span-2" name="summary" label="Summary" type="textarea" rows="3" :value="$service->summary" max="2000" required />
                        <x-admin.field class="sm:col-span-2" name="body" label="Detailed description (rich text, optional)" type="textarea" rows="5" :value="$service->body" />
                        <x-admin.field class="sm:col-span-2" name="standards_text" label="Standards / regulations" :value="implode(', ', old('standards', $service->standards ?? []))"
                            help="Comma separated, e.g. SOLAS Ch. II-2, MEPC.108(49)" />
                    </div>
                </section>

                <section class="card" data-repeater>
                    <div class="card-head">
                        <h2>Scope of work</h2>
                        <button type="button" class="btn btn-ghost btn-sm" data-add-row>Add row</button>
                    </div>
                    <div class="card-body space-y-3" data-rows>
                        @foreach ([...$scopeRows, ['title' => '', 'text' => '']] as $i => $row)
                            <div class="grid gap-3 border-b border-hairline pb-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_auto]" data-row>
                                <input name="scope[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" class="input" placeholder="Item, e.g. Breaker and protection relay testing" aria-label="Scope item title">
                                <input name="scope[{{ $i }}][text]" value="{{ $row['text'] ?? '' }}" class="input" placeholder="Detail (optional)" aria-label="Scope item detail">
                                <button type="button" class="btn btn-ghost btn-sm" data-remove-row aria-label="Remove row">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <template>
                        <div class="grid gap-3 border-b border-hairline pb-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_auto]" data-row>
                            <input name="scope[__INDEX__][title]" class="input" placeholder="Item" aria-label="Scope item title">
                            <input name="scope[__INDEX__][text]" class="input" placeholder="Detail (optional)" aria-label="Scope item detail">
                            <button type="button" class="btn btn-ghost btn-sm" data-remove-row aria-label="Remove row">Remove</button>
                        </div>
                    </template>
                </section>

                <section class="card">
                    <div class="card-head"><h2>Display &amp; SEO</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="sort_order" label="Sort order" type="number" :value="$service->sort_order ?? 0" />
                        <div class="flex flex-col justify-end gap-2">
                            <x-admin.field name="is_active" label="Live on website" type="checkbox" :value="$service->is_active" />
                            <x-admin.field name="is_featured" label="Feature on home page" type="checkbox" :value="$service->is_featured" />
                        </div>
                        <x-admin.field class="sm:col-span-2" name="meta_title" label="Meta title" :value="$service->meta_title" max="70" />
                        <x-admin.field class="sm:col-span-2" name="meta_description" label="Meta description" type="textarea" rows="2" :value="$service->meta_description" max="170" />
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.services.index') }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-signal">{{ $editing ? 'Save service' : 'Create service' }}</button>
                </div>
            </form>

            @if ($editing)
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" data-confirm="Delete “{{ $service->name }}” and its photos?">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger">Delete service</button>
                </form>
            @endif
        </div>

        <div>
            @if ($editing)
                <x-admin.media-manager :owner="$service" type="service" :collections="['hero' => 'Main photo', 'gallery' => 'Photo gallery']" />
            @else
                <div class="card card-body text-steel">Save the service first, then add photos.</div>
            @endif
        </div>
    </div>
</x-admin.layout>

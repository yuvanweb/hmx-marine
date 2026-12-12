@php
    $editing = $product->exists;
    $specRows = old('specs', $product->specs ?? []);
@endphp
<x-admin.layout :title="$editing ? 'Edit item: '.$product->name : 'Add catalog item'" eyebrow="Catalog Items">
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_440px]">
        <div class="space-y-6">
            <form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" class="space-y-6">
                @csrf
                @if ($editing) @method('PUT') @endif

                <section class="card">
                    <div class="card-head"><h2>Item</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="product_category_id" label="Category" type="select" :value="$product->product_category_id" required
                            :options="$categories->pluck('name', 'id')->all()" />
                        <x-admin.field name="name" label="Name" :value="$product->name" max="180" required />
                        <x-admin.field name="part_number" label="Part number" :value="$product->part_number" max="80" />
                        <x-admin.field name="manufacturer" label="Manufacturer / maker" :value="$product->manufacturer" max="120" />
                        <x-admin.field name="slug" label="URL slug" :value="$product->slug" max="150" help="Generated from the name if left blank." />
                        <x-admin.field name="unit" label="Unit" :value="$product->unit" max="30" placeholder="pcs, set, lot" />
                        <x-admin.field class="sm:col-span-2" name="summary" label="Summary" type="textarea" rows="3" :value="$product->summary" max="2000" required />
                        <x-admin.field class="sm:col-span-2" name="description" label="Description (rich text, optional)" type="textarea" rows="5" :value="$product->description" />
                    </div>
                </section>

                <section class="card" data-repeater>
                    <div class="card-head">
                        <h2>Technical specifications</h2>
                        <button type="button" class="btn btn-ghost btn-sm" data-add-row>Add row</button>
                    </div>
                    <div class="card-body space-y-3" data-rows>
                        @foreach ([...$specRows, ['label' => '', 'value' => '']] as $i => $row)
                            <div class="grid gap-3 border-b border-hairline pb-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_auto]" data-row>
                                <input name="specs[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" class="input" placeholder="Label, e.g. Voltage" aria-label="Specification label">
                                <input name="specs[{{ $i }}][value]" value="{{ $row['value'] ?? '' }}" class="input" placeholder="Value, e.g. 24 V DC" aria-label="Specification value">
                                <button type="button" class="btn btn-ghost btn-sm" data-remove-row aria-label="Remove row">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <template>
                        <div class="grid gap-3 border-b border-hairline pb-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)_auto]" data-row>
                            <input name="specs[__INDEX__][label]" class="input" placeholder="Label" aria-label="Specification label">
                            <input name="specs[__INDEX__][value]" class="input" placeholder="Value" aria-label="Specification value">
                            <button type="button" class="btn btn-ghost btn-sm" data-remove-row aria-label="Remove row">Remove</button>
                        </div>
                    </template>
                </section>

                <section class="card">
                    <div class="card-head"><h2>Display &amp; SEO</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="sort_order" label="Sort order" type="number" :value="$product->sort_order ?? 0" />
                        <div class="flex flex-col justify-end gap-2">
                            <x-admin.field name="is_active" label="Live in catalog" type="checkbox" :value="$product->is_active" />
                            <x-admin.field name="is_featured" label="Feature on home page" type="checkbox" :value="$product->is_featured" />
                        </div>
                        <x-admin.field class="sm:col-span-2" name="meta_title" label="Meta title" :value="$product->meta_title" max="70" />
                        <x-admin.field class="sm:col-span-2" name="meta_description" label="Meta description" type="textarea" rows="2" :value="$product->meta_description" max="170" />
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-signal">{{ $editing ? 'Save item' : 'Create item' }}</button>
                </div>
            </form>

            @if ($editing)
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete “{{ $product->name }}” with its photos and datasheets?">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger">Delete item</button>
                </form>
            @endif
        </div>

        <div>
            @if ($editing)
                <x-admin.media-manager :owner="$product" type="product"
                    :collections="['hero' => 'Product photo', 'gallery' => 'Additional photos', 'datasheet' => 'Datasheets (PDF)']" />
            @else
                <div class="card card-body text-steel">Save the item first, then add photos and datasheets.</div>
            @endif
        </div>
    </div>
</x-admin.layout>

<x-admin.layout title="Catalog Categories" eyebrow="Spare Parts & Ship Stores">
    <p class="mb-4 max-w-3xl text-steel">Categories drive the filter tabs on the public Spare Parts &amp; Ship Stores catalog.</p>

    <div class="card mb-6 overflow-x-auto">
        <table class="table">
            <thead><tr><th class="w-20">Order</th><th>Name</th><th>Slug</th><th>Description</th><th>Items</th><th></th></tr></thead>
            <tbody>
            @foreach ($categories as $c)
                @php
                    $confirmMsg = $c->products_count > 0
                        ? "Delete category “{$c->name}” and its {$c->products_count} product(s)?"
                        : "Delete category “{$c->name}”?";
                @endphp
                <tr>
                    <td colspan="6" class="p-0">
                        <form id="update-cat-{{ $c->id }}" method="POST" action="{{ route('admin.categories.update', $c) }}" class="grid items-center gap-2 px-3 py-2.5 md:grid-cols-[80px_1fr_1fr_2fr_60px_auto]">
                            @csrf @method('PUT')
                            <input name="sort_order" type="number" value="{{ $c->sort_order }}" class="input py-1.5" aria-label="Sort order for {{ $c->name }}">
                            <input name="name" value="{{ $c->name }}" required maxlength="120" class="input py-1.5" aria-label="Name">
                            <input name="slug" value="{{ $c->slug }}" maxlength="80" class="input py-1.5" aria-label="Slug">
                            <input name="description" value="{{ $c->description }}" maxlength="1000" class="input py-1.5" aria-label="Description">
                            <span class="py-1.5 tabular-nums text-steel">{{ $c->products_count }}</span>
                            <span class="flex items-center gap-2">
                                <button class="btn btn-ghost btn-sm">Save</button>
                                <button type="submit" form="delete-cat-{{ $c->id }}" class="btn btn-danger btn-sm">Delete</button>
                            </span>
                        </form>
                        <form id="delete-cat-{{ $c->id }}" method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="hidden" data-confirm="{{ $confirmMsg }}">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <section class="card max-w-3xl">
        <div class="card-head"><h2>Add category</h2></div>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card-body grid gap-4 sm:grid-cols-2">
            @csrf
            <x-admin.field name="name" label="Name" required max="120" />
            <x-admin.field name="sort_order" label="Sort order" type="number" :value="$categories->max('sort_order') + 1" />
            <x-admin.field class="sm:col-span-2" name="description" label="Description" max="1000" />
            <div class="sm:col-span-2"><button class="btn btn-signal">Add category</button></div>
        </form>
    </section>
</x-admin.layout>

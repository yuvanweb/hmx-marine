<x-admin.layout title="Catalog Items" eyebrow="Spare Parts & Ship Stores">
    <x-slot:actions>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Categories</a>
        <a href="{{ route('admin.products.create', array_filter(['category' => $filters['category'] ?? null])) }}" class="btn btn-signal">Add item</a>
    </x-slot:actions>

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div class="min-w-[220px] flex-1">
            <label for="q" class="label">Search</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="Name, part number, manufacturer…">
        </div>
        <div>
            <label for="category" class="label">Category</label>
            <select id="category" name="category" class="input">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) ($filters['category'] ?? '') === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-navy">Filter</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Item</th><th>Category</th><th>Part no. / Maker</th><th>Specs</th><th>Files</th><th>State</th><th></th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td><span class="font-semibold text-navy">{{ $p->name }}</span><br><span class="text-steel">{{ \Illuminate\Support\Str::limit($p->summary, 80) }}</span></td>
                    <td class="whitespace-nowrap text-steel">{{ $p->category->name }}</td>
                    <td class="text-steel">{{ $p->part_number ?: '—' }}<br>{{ $p->manufacturer ?: '' }}</td>
                    <td class="tabular-nums">{{ count($p->specs ?? []) }}</td>
                    <td class="tabular-nums">{{ $p->media_count }}</td>
                    <td class="whitespace-nowrap">
                        @if ($p->is_active)<span class="badge badge-ok">Live</span>@else<span class="badge badge-muted">Hidden</span>@endif
                        @if ($p->is_featured)<span class="badge badge-muted">Featured</span>@endif
                    </td>
                    <td class="text-right"><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="py-8 text-center text-steel">No catalog items match.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</x-admin.layout>

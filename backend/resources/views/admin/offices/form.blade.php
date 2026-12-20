@php $isEdit = $office->exists; @endphp
<x-admin.layout :title="$isEdit ? 'Edit office: '.$office->name : 'Add office'" eyebrow="Offices">
    <x-slot:actions>
        <a href="{{ route('admin.offices.index') }}" class="btn btn-ghost">Back to offices</a>
    </x-slot:actions>

    <div class="max-w-3xl space-y-6">
        <form method="POST" action="{{ $isEdit ? route('admin.offices.update', $office) : route('admin.offices.store') }}" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <section class="card">
                <div class="card-head"><h2>Office details</h2></div>
                <div class="card-body grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="name" label="Office title" :value="$office->name" max="150" required />
                    <x-admin.field name="entity_name" label="Entity / company name" :value="$office->entity_name" max="150" />
                    <x-admin.field name="city" label="City" :value="$office->city" max="100" required />
                    <x-admin.field name="country" label="Country" :value="$office->country" max="100" required />
                    <x-admin.field class="sm:col-span-2" name="address" label="Full address" type="textarea" rows="4" :value="$office->address" max="1000" required />
                    <x-admin.field name="sort_order" label="Sort order" type="number" :value="$office->sort_order ?? 0" />
                    <div class="flex flex-col justify-end gap-2">
                        <x-admin.field name="is_head_office" label="Head Office" type="checkbox" :value="$office->is_head_office" />
                        <x-admin.field name="is_active" label="Live on website" type="checkbox" :value="$office->is_active ?? true" />
                    </div>
                </div>
            </section>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.offices.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-signal">{{ $isEdit ? 'Save office' : 'Create office' }}</button>
            </div>
        </form>

        @if ($isEdit)
            <form method="POST" action="{{ route('admin.offices.destroy', $office) }}" data-confirm="Delete “{{ $office->name }}”?">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Delete office</button>
            </form>
        @endif
    </div>
</x-admin.layout>

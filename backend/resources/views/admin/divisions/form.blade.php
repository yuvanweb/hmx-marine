<x-admin.layout :title="'Edit division: '.$division->name" eyebrow="Divisions">
    <x-slot:actions>
        <a href="{{ route('admin.divisions.index') }}" class="btn btn-ghost">Back to divisions</a>
    </x-slot:actions>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_440px]">
        <div>
            <form method="POST" action="{{ route('admin.divisions.update', $division) }}" class="space-y-6">
                @csrf @method('PUT')

                <section class="card">
                    <div class="card-head"><h2>Division {{ $division->code }}</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="code" label="Code" :value="$division->code" max="10" required />
                        <x-admin.field name="sort_order" label="Sort order" type="number" :value="$division->sort_order" required />
                        <x-admin.field class="sm:col-span-2" name="name" label="Name" :value="$division->name" max="120" required />
                        <x-admin.field class="sm:col-span-2" name="tagline" label="Tagline" :value="$division->tagline" max="200" />
                        <x-admin.field class="sm:col-span-2" name="summary" label="Summary" type="textarea" rows="4" :value="$division->summary" max="2000" required />
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.divisions.index') }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-signal">Save division</button>
                </div>
            </form>
        </div>

        <div>
            <x-admin.media-manager :owner="$division" type="division" :collections="['hero' => 'Card photo']" />
        </div>
    </div>
</x-admin.layout>


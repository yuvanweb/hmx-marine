<x-admin.layout title="Offices" eyebrow="Global Presence">
    <x-slot:actions>
        <a href="{{ route('admin.offices.create') }}" class="btn btn-signal">Add office</a>
    </x-slot:actions>

    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="w-12">#</th>
                <th>Office</th>
                <th>Entity</th>
                <th>City / Country</th>
                <th>State</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($offices as $office)
                <tr>
                    <td class="tabular-nums text-steel">{{ $office->sort_order }}</td>
                    <td class="font-semibold text-navy">
                        {{ $office->name }}
                        @if ($office->is_head_office)
                            <span class="badge badge-muted ml-1">Head Office</span>
                        @endif
                    </td>
                    <td class="text-steel">{{ $office->entity_name ?? '—' }}</td>
                    <td class="text-steel">{{ $office->city }}, {{ $office->country }}</td>
                    <td>
                        @if ($office->is_active)
                            <span class="badge badge-ok">Live</span>
                        @else
                            <span class="badge badge-muted">Hidden</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <a href="{{ route('admin.offices.edit', $office) }}" class="btn btn-ghost btn-sm">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-steel">No offices configured yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layout>

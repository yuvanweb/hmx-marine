<x-admin.layout title="Services" eyebrow="Content">
    <x-slot:actions>
        <a href="{{ route('admin.services.create') }}" class="btn btn-signal">Add service</a>
    </x-slot:actions>

    <div class="space-y-6">
        @foreach ($divisions as $division)
            @foreach ($division->services->groupBy('track') as $track => $services)
                <section class="card" aria-labelledby="div-{{ $division->id }}-{{ $track }}">
                    <div class="card-head">
                        <h2 id="div-{{ $division->id }}-{{ $track }}">
                            <span class="text-ink">{{ $division->code }}</span> {{ $division->name }}
                            @if ($division->services->pluck('track')->unique()->count() > 1)<span class="font-sans text-[13px] font-medium text-steel"> — {{ \App\Models\Service::TRACKS[$track] }}</span>@endif
                        </h2>
                        <a href="{{ route('admin.services.create', ['division' => $division->id, 'track' => $track]) }}" class="text-[13px] font-semibold text-ink hover:underline">Add here</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead><tr><th class="w-12">#</th><th>Service</th><th>System group</th><th>Standards</th><th>Photos</th><th>State</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($services as $s)
                                <tr>
                                    <td class="tabular-nums text-steel">{{ $s->sort_order }}</td>
                                    <td><span class="font-semibold text-navy">{{ $s->name }}</span>@if ($s->headline)<br><span class="text-steel">{{ $s->headline }}</span>@endif</td>
                                    <td class="text-steel">{{ $s->system_group }}</td>
                                    <td class="text-steel">{{ implode(', ', $s->standards ?? []) ?: '—' }}</td>
                                    <td class="tabular-nums">{{ $s->media_count }}</td>
                                    <td class="whitespace-nowrap">
                                        @if ($s->is_active)<span class="badge badge-ok">Live</span>@else<span class="badge badge-muted">Hidden</span>@endif
                                        @if ($s->is_featured)<span class="badge badge-muted">Featured</span>@endif
                                    </td>
                                    <td class="text-right"><a href="{{ route('admin.services.edit', $s) }}" class="btn btn-ghost btn-sm">Edit</a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        @endforeach
    </div>
</x-admin.layout>

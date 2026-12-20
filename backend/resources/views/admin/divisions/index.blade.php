<x-admin.layout title="Divisions" eyebrow="Content">
    <p class="mb-4 max-w-3xl text-steel">The five core service divisions shown on the Home, About, Services, and AI Solutions pages.</p>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="w-16">Code</th>
                <th>Division</th>
                <th>Services</th>
                <th>Photos</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($divisions as $d)
                <tr>
                    <td class="font-display font-bold tabular-nums text-ink">{{ $d->code }}</td>
                    <td>
                        <span class="font-semibold text-navy">{{ $d->name }}</span>
                        @if ($d->tagline)<br><span class="text-steel">{{ $d->tagline }}</span>@endif
                    </td>
                    <td class="tabular-nums">{{ $d->services_count }}</td>
                    <td class="tabular-nums">{{ $d->media_count }}</td>
                    <td class="text-right">
                        <a href="{{ route('admin.divisions.edit', $d) }}" class="btn btn-ghost btn-sm">Edit</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-admin.layout>


<x-admin.layout title="Users" eyebrow="Administration">
    <x-slot:actions>
        <a href="{{ route('admin.users.create') }}" class="btn btn-signal">Add user</a>
    </x-slot:actions>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last sign-in</th><th>State</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td class="font-semibold text-navy">{{ $u->name }}</td>
                    <td class="text-steel">{{ $u->email }}</td>
                    <td>{{ \App\Models\User::ROLES[$u->role] ?? $u->role }}</td>
                    <td class="text-steel">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                    <td>@if ($u->is_active)<span class="badge badge-ok">Active</span>@else<span class="badge badge-muted">Disabled</span>@endif</td>
                    <td class="text-right"><a href="{{ route('admin.users.edit', $u) }}" class="btn btn-ghost btn-sm">Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p class="mt-4 text-[12px] text-steel">Administrators manage settings and users. Content editors manage pages, services and the catalog. Engineers can be assigned RFQs and work the CRM.</p>
</x-admin.layout>

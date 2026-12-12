<x-admin.layout :title="$user->exists ? 'Edit user: '.$user->name : 'Add user'" eyebrow="Users">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card max-w-2xl">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="card-body grid gap-4 sm:grid-cols-2">
            <x-admin.field name="name" label="Name" :value="$user->name" required max="120" />
            <x-admin.field name="email" label="Email" type="email" :value="$user->email" required />
            <x-admin.field name="role" label="Role" type="select" :value="$user->role" :options="\App\Models\User::ROLES" />
            <div class="flex items-end"><x-admin.field name="is_active" label="Account active" type="checkbox" :value="$user->is_active" /></div>
            <x-admin.field name="password" label="{{ $user->exists ? 'New password' : 'Password' }}" type="password" :required="! $user->exists"
                help="{{ $user->exists ? 'Leave blank to keep the current password. ' : '' }}At least 12 characters with upper- and lower-case letters and a number." />
            <x-admin.field name="password_confirmation" label="Confirm password" type="password" :required="! $user->exists" />
        </div>
        <div class="flex justify-end gap-3 border-t border-hairline px-5 py-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-signal">{{ $user->exists ? 'Save user' : 'Create user' }}</button>
        </div>
    </form>
</x-admin.layout>

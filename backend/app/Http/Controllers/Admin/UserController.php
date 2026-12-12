<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => 'engineer', 'is_active' => true])]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $d = $request->validated();
        User::create([
            'name' => strip_tags($d['name']),
            'email' => strtolower($d['email']),
            'role' => $d['role'],
            'is_active' => $d['is_active'],
            'password' => $d['password'],
        ]);

        return redirect()->route('admin.users.index')->with('status', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $d = $request->validated();

        if ($user->is($request->user()) && (! $d['is_active'] || $d['role'] !== 'admin')) {
            return back()->withErrors(['role' => 'You cannot remove your own administrator access.']);
        }

        $user->fill([
            'name' => strip_tags($d['name']),
            'email' => strtolower($d['email']),
            'role' => $d['role'],
            'is_active' => $d['is_active'],
        ]);
        if (! empty($d['password'])) {
            $user->password = $d['password'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'User saved.');
    }
}

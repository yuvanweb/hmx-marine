<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(): View
    {
        return view('admin.divisions.index', [
            'divisions' => Division::withCount(['services', 'media'])->orderBy('sort_order')->get(),
        ]);
    }

    public function edit(Division $division): View
    {
        $division->load('media');

        return view('admin.divisions.form', ['division' => $division]);
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'summary' => ['required', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $division->update($data);

        return redirect()->route('admin.divisions.edit', $division)->with('status', "Division “{$division->name}” updated.");
    }
}


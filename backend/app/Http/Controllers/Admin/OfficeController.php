<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfficeController extends Controller
{
    public function index(): View
    {
        return view('admin.offices.index', [
            'offices' => Office::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.offices.form', ['office' => new Office(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOffice($request);
        $data['slug'] = Str::slug($data['city'].'-'.$data['country']);
        $office = Office::create($data);

        return redirect()->route('admin.offices.edit', $office)->with('status', 'Office created.');
    }

    public function edit(Office $office): View
    {
        return view('admin.offices.form', ['office' => $office]);
    }

    public function update(Request $request, Office $office): RedirectResponse
    {
        $office->update($this->validateOffice($request));

        return redirect()->route('admin.offices.edit', $office)->with('status', 'Office updated.');
    }

    public function destroy(Office $office): RedirectResponse
    {
        $office->delete();

        return redirect()->route('admin.offices.index')->with('status', 'Office deleted.');
    }

    /** @return array<string, mixed> */
    private function validateOffice(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'entity_name' => ['nullable', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_head_office'] = $request->boolean('is_head_office');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}


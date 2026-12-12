<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Division;
use App\Models\Service;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $divisions = Division::orderBy('sort_order')
            ->with(['services' => fn ($q) => $q->withCount('media')->orderBy('track')->orderBy('sort_order')])
            ->get();

        return view('admin.services.index', ['divisions' => $divisions]);
    }

    public function create(Request $request): View
    {
        $service = new Service([
            'division_id' => $request->integer('division') ?: null,
            'track' => $request->input('track', 'in_service'),
            'is_active' => true,
            'scope' => [],
            'standards' => [],
        ]);

        return view('admin.services.form', ['service' => $service, 'divisions' => Division::orderBy('sort_order')->get()]);
    }

    public function store(ServiceRequest $request, HtmlSanitizer $html): RedirectResponse
    {
        $service = Service::create($this->payload($request, $html));

        return redirect()->route('admin.services.edit', $service)->with('status', 'Service created — add photos below.');
    }

    public function edit(Service $service): View
    {
        $service->load('media');

        return view('admin.services.form', ['service' => $service, 'divisions' => Division::orderBy('sort_order')->get()]);
    }

    public function update(ServiceRequest $request, Service $service, HtmlSanitizer $html): RedirectResponse
    {
        $service->update($this->payload($request, $html));

        return redirect()->route('admin.services.edit', $service)->with('status', 'Service saved.');
    }

    public function destroy(Service $service, MediaService $media): RedirectResponse
    {
        $service->media()->get()->each(fn ($m) => $media->delete($m));
        $service->delete();

        return redirect()->route('admin.services.index')->with('status', "“{$service->name}” deleted.");
    }

    /** @return array<string, mixed> */
    private function payload(ServiceRequest $request, HtmlSanitizer $html): array
    {
        $d = $request->validated();

        return [
            'division_id' => $d['division_id'],
            'track' => $d['track'],
            'name' => $html->plain($d['name']),
            'slug' => $d['slug'],
            'headline' => $html->plain($d['headline'] ?? null),
            'system_group' => $html->plain($d['system_group'] ?? null),
            'summary' => $html->plain($d['summary']),
            'body' => $html->clean($d['body'] ?? null),
            'scope' => $d['scope'] ?? [],
            'standards' => $d['standards'] ?? [],
            'is_featured' => $d['is_featured'],
            'is_active' => $d['is_active'],
            'sort_order' => $d['sort_order'] ?? 0,
            'meta_title' => $html->plain($d['meta_title'] ?? null),
            'meta_description' => $html->plain($d['meta_description'] ?? null),
        ];
    }
}

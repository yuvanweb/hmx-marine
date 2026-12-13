<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ClientRole;
use App\Enums\Urgency;
use App\Http\Requests\Api\StoreInquiryRequest;
use App\Http\Resources\DivisionResource;
use App\Http\Resources\ProductCategoryResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ServiceResource;
use App\Models\ComplianceStandard;
use App\Models\Division;
use App\Models\GlobalSetting;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\Cache;

/**
 * Assembles everything one public page needs, so each Next.js route renders
 * from a single API call.
 */
final class PageContentService
{
    /** Request-scoped memo cache to avoid repeated queries within one API call. */
    private ?array $complianceMemo = null;
    private ?array $workflowMemo = null;

    /** Settings safe to expose publicly (excludes notification routing etc.). */
    private const PUBLIC_SETTINGS = [
        'company_name', 'company_brand', 'company_email', 'company_phone', 'company_phone_display',
        'office_location', 'service_area', 'port_desk_hours',
        'whatsapp_enabled', 'whatsapp_phone_number', 'whatsapp_default_message', 'whatsapp_button_label',
        'site_url', 'site_name', 'default_meta_description',
        'theme_primary_navy', 'theme_accent_orange', 'theme_hull_green',
    ];

    /** @return array<string, mixed> */
    public function publicSettings(): array
    {
        return array_intersect_key(GlobalSetting::allTyped(), array_flip(self::PUBLIC_SETTINGS));
    }

    /** @return array<string, mixed> */
    public function site(): array
    {
        return Cache::remember('api.site.v1', 600, function () {
            return [
                'settings' => $this->publicSettings(),
                'navigation' => Page::published()->orderBy('sort_order')->get(['slug', 'route_path', 'nav_label'])
                    ->map(fn (Page $p) => ['slug' => $p->slug, 'path' => $p->route_path, 'label' => $p->nav_label])
                    ->values()->toArray(),
                'divisions' => Division::orderBy('sort_order')->get()
                    ->map(fn (Division $d) => ['slug' => $d->slug, 'code' => $d->code, 'name' => $d->name, 'page_slug' => $d->page_slug])
                    ->values()->toArray(),
                'compliance' => $this->compliance(),
            ];
        });
    }

    /** @return array<string, mixed> */
    public function related(Page $page): array
    {
        return match ($page->slug) {
            'home' => [
                'divisions' => DivisionResource::collection(Division::with('hero')->orderBy('sort_order')->get()),
                'workflow' => $this->workflow(),
                'compliance' => $this->compliance(),
                'featured_services' => ServiceResource::collection(
                    Service::active()->where('is_featured', true)->where('track', 'in_service')
                        ->with(['division', 'hero'])->limit(6)->get()
                ),
                'featured_products' => ProductResource::collection(
                    Product::active()->where('is_featured', true)->with(['category', 'hero'])->limit(6)->get()
                ),
            ],
            'about' => [
                'workflow' => $this->workflow(),
                'compliance' => $this->compliance(),
                'divisions' => DivisionResource::collection(Division::orderBy('sort_order')->get()),
            ],
            'electrical-automation' => $this->divisionPayload('electrical-automation') + [
                'tracks' => Service::TRACKS,
            ],
            'vessel-inspection' => $this->divisionPayload('vessel-inspection') + [
                'compliance' => $this->compliance(),
                'workflow' => $this->workflow(),
            ],
            'spare-parts-stores' => $this->divisionPayload('spare-parts-stores') + [
                'categories' => ProductCategoryResource::collection(
                    ProductCategory::withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('sort_order')->get()
                ),
                'products' => ProductResource::collection(
                    Product::active()->with(['category', 'hero', 'documents'])->get()
                ),
            ],
            'contact' => [
                'rfq' => $this->rfqOptions(),
            ],
            default => [],
        };
    }

    /** @return array<string, mixed> */
    public function rfqOptions(): array
    {
        return [
            'roles' => collect(ClientRole::options())->map(fn ($label, $value) => compact('value', 'label'))->values(),
            'urgencies' => collect(Urgency::options())->map(fn ($label, $value) => compact('value', 'label'))->values(),
            'categories' => config('hmx.rfq.categories'),
            'services' => Service::active()->with('division:id,name')->get(['id', 'division_id', 'slug', 'name', 'track'])
                ->map(fn (Service $s) => ['slug' => $s->slug, 'name' => $s->name, 'division' => $s->division->name, 'track' => $s->track]),
            'attachment' => [
                'extensions' => array_keys(config('hmx.rfq.attachment_mimes')),
                'max_kb' => config('hmx.rfq.attachment_max_kb'),
            ],
            'honeypot_field' => StoreInquiryRequest::HONEYPOT,
        ];
    }

    /** @return array<string, mixed> */
    private function divisionPayload(string $pageSlug): array
    {
        $division = Division::where('page_slug', $pageSlug)
            ->with(['hero', 'services' => fn ($q) => $q->where('is_active', true)->with(['hero', 'gallery'])])
            ->first();

        return [
            'division' => $division ? new DivisionResource($division) : null,
        ];
    }

    /** @return list<array<string, mixed>> */
    private function workflow(): array
    {
        return $this->workflowMemo ??= WorkflowStep::orderBy('sort_order')->get(['number', 'title', 'description'])->toArray();
    }

    /** @return list<array<string, mixed>> */
    private function compliance(): array
    {
        return $this->complianceMemo ??= ComplianceStandard::orderBy('sort_order')->get(['code', 'name', 'description'])->toArray();
    }
}

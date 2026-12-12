<?php

namespace Tests\Feature;

use App\Models\GlobalSetting;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
    }

    public function test_site_payload_exposes_whatsapp_widget_settings_but_not_internal_ones(): void
    {
        $res = $this->getJson('/api/v1/site')->assertOk();

        $res->assertJsonPath('data.settings.whatsapp_enabled', true)
            ->assertJsonPath('data.settings.whatsapp_phone_number', '971568177357')
            ->assertJsonPath('data.settings.whatsapp_button_label', '24/7 Port & Marine Desk')
            ->assertJsonCount(6, 'data.navigation')
            ->assertJsonMissingPath('data.settings.rfq_alert_email');
    }

    public function test_all_six_pages_resolve_with_seo_fields(): void
    {
        foreach (['home', 'about', 'electrical-automation', 'vessel-inspection', 'spare-parts-stores', 'contact'] as $slug) {
            $this->getJson("/api/v1/pages/{$slug}")
                ->assertOk()
                ->assertJsonPath('data.slug', $slug)
                ->assertJsonStructure(['data' => ['title', 'seo' => ['meta_title', 'meta_description', 'canonical_url', 'robots_index']], 'related']);
        }
    }

    public function test_electrical_page_carries_both_tracks(): void
    {
        $services = collect($this->getJson('/api/v1/pages/electrical-automation')->json('related.division.services'));

        $this->assertSame(15, $services->where('track', 'in_service')->count());
        $this->assertSame(8, $services->where('track', 'newbuild')->count());
    }

    public function test_unknown_page_is_json_404(): void
    {
        $this->getJson('/api/v1/pages/does-not-exist')->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_unpublished_page_is_hidden(): void
    {
        Page::where('slug', 'about')->update(['is_published' => false]);
        $this->getJson('/api/v1/pages/about')->assertNotFound();
    }

    public function test_catalog_filters_by_category_and_search(): void
    {
        $this->getJson('/api/v1/catalog/products?category=electrical')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/catalog/products?q=batter')->assertOk()->assertJsonPath('data.0.slug', 'marine-batteries');
        $this->getJson('/api/v1/catalog/products?category=../../etc')->assertUnprocessable();
    }

    public function test_settings_change_is_reflected_immediately(): void
    {
        GlobalSetting::where('key', 'whatsapp_phone_number')->first()->update(['value' => '971500000001']);

        $this->getJson('/api/v1/site')->assertJsonPath('data.settings.whatsapp_phone_number', '971500000001');
    }

    public function test_api_sends_security_headers(): void
    {
        $this->getJson('/api/v1/site')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy', "default-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'");
    }

    public function test_cors_allows_only_the_frontend_origin(): void
    {
        $this->withHeaders(['Origin' => 'http://localhost:3000'])->getJson('/api/v1/site')
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');

        $res = $this->withHeaders(['Origin' => 'https://evil.example'])->getJson('/api/v1/site');
        $this->assertNotSame('https://evil.example', $res->headers->get('Access-Control-Allow-Origin'));
        $this->assertNotSame('*', $res->headers->get('Access-Control-Allow-Origin'));
    }
}

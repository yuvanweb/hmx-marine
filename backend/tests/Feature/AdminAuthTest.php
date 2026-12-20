<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/inquiries')->assertRedirect('/admin/login');
    }

    public function test_login_page_has_security_headers_and_strict_csp(): void
    {
        $res = $this->get('/admin/login')->assertOk();
        $res->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
        $csp = $res->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringNotContainsString('unsafe-inline', $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
    }

    public function test_admin_csp_allows_media_thumbnails_from_the_storage_origin(): void
    {
        config(['filesystems.disks.public.url' => 'https://cdn.hmxmarine.test/storage']);

        $csp = $this->get('/admin/login')->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("img-src 'self' data: blob: https://cdn.hmxmarine.test;", $csp);
        $this->assertStringContainsString("script-src 'self';", $csp, 'only images gain the media origin');
    }

    public function test_valid_login_reaches_dashboard_and_records_time(): void
    {
        $user = $this->admin();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->get('/admin')->assertOk()->assertSee('HMX Marine Overview')->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_wrong_password_and_disabled_account_get_same_generic_error(): void
    {
        $user = $this->admin();
        $disabled = $this->admin('admin', false);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'nope'])->assertSessionHasErrors(['email' => 'These credentials do not match an active account.']);
        $this->post('/admin/login', ['email' => $disabled->email, 'password' => 'password'])->assertSessionHasErrors(['email' => 'These credentials do not match an active account.']);
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->admin();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong']);
        }
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_mid_session(): void
    {
        $user = $this->admin();
        $this->actingAs($user)->get('/admin')->assertOk();

        $user->update(['is_active' => false]);
        $this->actingAs($user->fresh())->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_editors_cannot_reach_settings_or_users(): void
    {
        $editor = $this->admin('editor');
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/pages')->assertOk();
    }
}

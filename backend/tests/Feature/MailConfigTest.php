<?php

namespace Tests\Feature;

use App\Jobs\SendRfqNotificationsJob;
use App\Jobs\SendStatusUpdateEmailJob;
use App\Mail\RfqAlertMail;
use App\Mail\RfqReceivedMail;
use App\Mail\RfqStatusUpdateMail;
use App\Models\GlobalSetting;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class MailConfigTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
    }

    public function test_mail_test_command_sends_all_templates_without_touching_the_database(): void
    {
        Mail::fake();

        $this->artisan('hmx:mail-test', ['to' => 'ops@example.com', '--templates' => true])
            ->expectsOutputToContain('Connection test sent to ops@example.com')
            ->assertSuccessful();

        Mail::assertSent(RfqReceivedMail::class, fn ($m) => $m->hasTo('ops@example.com') && str_contains($m->render(), 'TEST VESSEL'));
        Mail::assertSent(RfqAlertMail::class);
        Mail::assertSent(RfqStatusUpdateMail::class);
        $this->assertSame(0, Inquiry::count());
    }

    public function test_mail_test_command_rejects_a_bad_address_and_masks_the_password(): void
    {
        $this->artisan('hmx:mail-test', ['to' => 'not-an-email'])->assertExitCode(2);

        config(['mail.default' => 'array', 'mail.mailers.array.password' => 'super-secret-pass']);
        $this->artisan('hmx:mail-test', ['to' => 'ops@example.com'])
            ->doesntExpectOutputToContain('super-secret-pass')
            ->expectsOutputToContain('nothing leaves this server')
            ->assertSuccessful();
    }

    public function test_mail_test_command_diagnoses_an_unreachable_smtp_server(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 9,
            'mail.mailers.smtp.timeout' => 3,
        ]);

        $this->artisan('hmx:mail-test', ['to' => 'ops@example.com'])
            ->expectsOutputToContain('Cannot reach the mail server')
            ->assertFailed();
    }

    public function test_exhausted_email_jobs_are_written_to_the_rfq_audit_trail(): void
    {
        Queue::fake();
        $this->post('/api/v1/inquiries', $this->rfqPayload(), ['Accept' => 'application/json'])->assertCreated();
        $inquiry = Inquiry::firstOrFail();

        (new SendRfqNotificationsJob($inquiry->id))->failed(new RuntimeException('535 5.7.8 Username and Password not accepted'));
        (new SendStatusUpdateEmailJob($inquiry->id, 999))->failed(new RuntimeException('Connection timed out'));

        $failed = $inquiry->activities()->where('type', 'email_failed')->pluck('note');
        $this->assertCount(2, $failed);
        $this->assertStringContainsString('535 5.7.8', $failed->implode("\n"));
        $this->assertStringContainsString('Status update email could not be sent', $failed->implode("\n"));

        $this->actingAs($this->admin())->get("/admin/inquiries/{$inquiry->ticket_id}")
            ->assertOk()->assertSee('Email failed')->assertSee('Username and Password not accepted');
    }

    public function test_email_footer_uses_company_settings(): void
    {
        GlobalSetting::where('key', 'company_email')->update(['value' => 'desk@hmxmarine.com']);
        GlobalSetting::where('key', 'company_phone_display')->update(['value' => '+971-4 000 0001']);
        GlobalSetting::flushCache();

        Queue::fake();
        $this->post('/api/v1/inquiries', $this->rfqPayload(), ['Accept' => 'application/json'])->assertCreated();

        $html = (new RfqReceivedMail(Inquiry::firstOrFail()))->render();
        $this->assertStringContainsString('desk@hmxmarine.com', $html);
        $this->assertStringContainsString('+971-4 000 0001', $html);
    }
}

<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Jobs\SendStatusUpdateEmailJob;
use App\Mail\RfqStatusUpdateMail;
use App\Models\Inquiry;
use App\Services\InquiryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminInquiryTest extends TestCase
{
    use RefreshDatabase;

    private Inquiry $inquiry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
        Storage::fake('local');
        Queue::fake();

        $pdf = UploadedFile::fake()->createWithContent('requisition.pdf', "%PDF-1.4\n%%EOF");
        $this->post('/api/v1/inquiries', $this->rfqPayload(['attachment' => $pdf]), ['Accept' => 'application/json'])->assertCreated();
        $this->inquiry = Inquiry::firstOrFail();
    }

    public function test_inbox_and_detail_render(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/inquiries')->assertOk()->assertSee($this->inquiry->ticket_id)->assertSee('MT Example Star');
        $this->actingAs($admin)->get('/admin/inquiries?q=9074729')->assertOk()->assertSee($this->inquiry->ticket_id);
        $this->actingAs($admin)->get('/admin/inquiries?status=closed')->assertOk()->assertDontSee('MT Example Star');

        $this->actingAs($admin)->get("/admin/inquiries/{$this->inquiry->ticket_id}")
            ->assertOk()
            ->assertSee('24/7 Urgent Port Call')
            ->assertSee('Message client on WhatsApp')
            ->assertSee('Download requisition');
    }

    public function test_status_change_writes_audit_trail_and_emails_client_without_internal_note(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->actingAs($admin)->patch("/admin/inquiries/{$this->inquiry->ticket_id}/status", [
            'status' => 'quotation_sent',
            'note' => 'Margin 18% — do not share',
            'notify_client' => '1',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame(InquiryStatus::QuotationSent, $this->inquiry->fresh()->status);
        $this->assertDatabaseHas('inquiry_activities', [
            'inquiry_id' => $this->inquiry->id,
            'type' => 'status_changed',
            'from_status' => 'new_rfq',
            'to_status' => 'quotation_sent',
            'user_id' => $admin->id,
            'client_notified' => true,
        ]);

        // Run the queued status email.
        Queue::assertPushed(SendStatusUpdateEmailJob::class, function ($job) {
            $job->handle(app(InquiryService::class));

            return true;
        });
        Mail::assertSent(RfqStatusUpdateMail::class, function (RfqStatusUpdateMail $mail) {
            $html = $mail->render();

            return $mail->hasTo('ce@example.com')
                && str_contains($html, 'Quotation Sent')
                && ! str_contains($html, 'Margin 18%');
        });
    }

    public function test_same_status_is_rejected(): void
    {
        $this->actingAs($this->admin())->patch("/admin/inquiries/{$this->inquiry->ticket_id}/status", ['status' => 'new_rfq'])
            ->assertSessionHasErrors('status');
    }

    public function test_whatsapp_dispatch_is_logged_and_redirects_to_prefilled_link(): void
    {
        $res = $this->actingAs($this->admin())->get("/admin/inquiries/{$this->inquiry->ticket_id}/whatsapp?template=engineer_assigned");

        $location = $res->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/971501234567?text=', $location);
        $text = rawurldecode(substr($location, strpos($location, '=') + 1));
        $this->assertStringContainsString('an HMX Marine engineer has been assigned', $text);
        $this->assertStringContainsString($this->inquiry->ticket_id, $text);
        $this->assertDatabaseHas('inquiry_activities', ['inquiry_id' => $this->inquiry->id, 'type' => 'whatsapp_opened']);
    }

    public function test_notes_and_assignment_are_audited(): void
    {
        $admin = $this->admin();
        $engineer = $this->admin('engineer');

        $this->actingAs($admin)->post("/admin/inquiries/{$this->inquiry->ticket_id}/notes", ['note' => 'Called CE, vessel sails 18:00'])->assertRedirect();
        $this->actingAs($admin)->patch("/admin/inquiries/{$this->inquiry->ticket_id}/assign", ['assigned_to' => $engineer->id])->assertRedirect();

        $this->assertSame($engineer->id, $this->inquiry->fresh()->assigned_to);
        $this->assertDatabaseHas('inquiry_activities', ['type' => 'note', 'note' => 'Called CE, vessel sails 18:00']);
        $this->assertDatabaseHas('inquiry_activities', ['type' => 'assigned']);
    }

    public function test_attachment_downloads_only_for_staff(): void
    {
        $this->get("/admin/inquiries/{$this->inquiry->ticket_id}/attachment")->assertRedirect('/admin/login');

        $this->actingAs($this->admin())->get("/admin/inquiries/{$this->inquiry->ticket_id}/attachment")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/octet-stream')
            ->assertDownload('requisition.pdf');
    }

    public function test_only_admins_can_archive(): void
    {
        $this->actingAs($this->admin('editor'))->delete("/admin/inquiries/{$this->inquiry->ticket_id}")->assertForbidden();
        $this->actingAs($this->admin())->delete("/admin/inquiries/{$this->inquiry->ticket_id}")->assertRedirect('/admin/inquiries');
        $this->assertSoftDeleted($this->inquiry);
    }
}

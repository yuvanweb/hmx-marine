<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Jobs\SendRfqNotificationsJob;
use App\Mail\RfqAlertMail;
use App\Mail\RfqReceivedMail;
use App\Mail\RfqStatusUpdateMail;
use App\Models\Inquiry;
use App\Services\InquiryNotificationService;
use App\Services\InquiryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Role "Other" = general enquiry without vessel / port-call (RFQ) details. */
class GeneralEnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedHmx();
        Storage::fake('local');
        Queue::fake();
    }

    private function generalPayload(array $overrides = []): array
    {
        $payload = $this->rfqPayload(array_merge(['role' => 'other', 'category' => 'Other', 'message' => 'Do you supply marine electrical training for crew?'], $overrides));
        unset($payload['vessel_name'], $payload['imo_number'], $payload['port_of_call'], $payload['eta'], $payload['urgency']);

        return $payload;
    }

    public function test_other_role_is_offered_by_the_rfq_options(): void
    {
        $this->getJson('/api/v1/rfq/options')->assertOk()->assertJsonFragment(['value' => 'other', 'label' => 'Other']);
    }

    public function test_general_enquiry_needs_no_vessel_details(): void
    {
        $this->post('/api/v1/inquiries', $this->generalPayload(), ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.kind', 'Enquiry')
            ->assertJsonPath('data.vessel_name', null)
            ->assertJsonPath('data.urgency', 'Standard Quote');

        $inquiry = Inquiry::firstOrFail();
        $this->assertNull($inquiry->vessel_name);
        $this->assertNull($inquiry->port_of_call);
        $this->assertTrue($inquiry->isGeneralEnquiry());
        $this->assertSame('General enquiry', $inquiry->headline());
    }

    public function test_rfq_details_sent_with_role_other_are_discarded(): void
    {
        $pdf = UploadedFile::fake()->createWithContent('requisition.pdf', "%PDF-1.4\n%%EOF");
        $payload = $this->rfqPayload([
            'role' => 'other',
            'urgency' => 'urgent_port_call',
            'imo_number' => 'not-an-imo',   // would fail validation for an RFQ
            'items' => [['product' => 'does-not-exist', 'qty' => 2]],
            'attachment' => $pdf,
        ]);

        $this->post('/api/v1/inquiries', $payload, ['Accept' => 'application/json'])->assertCreated();

        $inquiry = Inquiry::firstOrFail();
        $this->assertNull($inquiry->vessel_name);
        $this->assertNull($inquiry->imo_number);
        $this->assertNull($inquiry->port_of_call);
        $this->assertNull($inquiry->eta);
        $this->assertNull($inquiry->items);
        $this->assertNull($inquiry->attachment_path);
        $this->assertFalse($inquiry->isUrgent());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_vessel_roles_still_require_vessel_and_port(): void
    {
        $payload = $this->generalPayload(['role' => 'superintendent']);

        $this->post('/api/v1/inquiries', $payload, ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['vessel_name', 'port_of_call']);
    }

    public function test_emails_whatsapp_and_admin_read_as_a_general_enquiry(): void
    {
        Mail::fake();
        $this->post('/api/v1/inquiries', $this->generalPayload(), ['Accept' => 'application/json'])->assertCreated();
        $inquiry = Inquiry::firstOrFail();

        (new SendRfqNotificationsJob($inquiry->id))->handle(app(InquiryNotificationService::class), app(InquiryService::class));

        Mail::assertSent(RfqAlertMail::class, function (RfqAlertMail $m) use ($inquiry) {
            $html = $m->render();

            return $m->envelope()->subject === "New Enquiry {$inquiry->ticket_id} — General enquiry"
                && str_contains($html, 'General enquiry') && ! str_contains($html, 'Port of call');
        });
        Mail::assertSent(RfqReceivedMail::class, function (RfqReceivedMail $m) {
            $html = $m->render();

            return str_contains($html, 'has logged your enquiry') && ! str_contains($html, ' at <strong>');
        });

        $status = (new RfqStatusUpdateMail($inquiry, InquiryStatus::PoConfirmed))->render();
        $this->assertStringContainsString('PO for enquiry '.$inquiry->ticket_id.' is confirmed. We are planning attendance / delivery.', $status);
        $this->assertStringNotContainsString('{vessel}', $status);

        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/inquiries')->assertOk()->assertSee('General enquiry');
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->ticket_id}")
            ->assertOk()->assertSee('Enquiry Detail')->assertSee('No vessel details')->assertDontSee('Vessel name');
    }
}

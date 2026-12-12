<?php

declare(strict_types=1);

namespace App\Mail;

use App\Enums\InquiryStatus;
use App\Models\GlobalSetting;
use App\Models\Inquiry;
use App\Services\WhatsAppNotificationService;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RfqStatusUpdateMail extends Mailable
{
    public function __construct(public Inquiry $inquiry, public InquiryStatus $status) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->inquiry->ticket_id} — {$this->status->label()}".($this->inquiry->isGeneralEnquiry() ? '' : " — {$this->inquiry->vessel_name}"),
            replyTo: [(string) GlobalSetting::get('company_email', 'Info@hmxmarine.com')],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.rfq.status', with: [
            'i' => $this->inquiry,
            'status' => $this->status,
            'statusText' => app(WhatsAppNotificationService::class)->statusMessage($this->inquiry, $this->status),
            'stages' => InquiryStatus::cases(),
            'phoneDisplay' => GlobalSetting::get('company_phone_display', '+971-56 81 77 357'),
        ]);
    }
}

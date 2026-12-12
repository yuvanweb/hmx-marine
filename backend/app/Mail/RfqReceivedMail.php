<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\GlobalSetting;
use App\Models\Inquiry;
use App\Services\WhatsAppNotificationService;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Client confirmation with the HMX-YYYY-XXXX reference. */
class RfqReceivedMail extends Mailable
{
    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->inquiry->kindLabel()} received — {$this->inquiry->ticket_id}".($this->inquiry->isGeneralEnquiry() ? '' : " — {$this->inquiry->vessel_name}"),
            replyTo: [(string) GlobalSetting::get('company_email', 'Info@hmxmarine.com')],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.rfq.received', with: [
            'i' => $this->inquiry,
            'whatsappUrl' => app(WhatsAppNotificationService::class)->clientRfqLink($this->inquiry),
            'phoneDisplay' => GlobalSetting::get('company_phone_display', '+971-56 81 77 357'),
        ]);
    }
}

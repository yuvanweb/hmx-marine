<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Inquiry;
use App\Services\WhatsAppNotificationService;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

/** Internal alert to the HMX port desk with the full RFQ and requisition file. */
class RfqAlertMail extends Mailable
{
    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $flag = $this->inquiry->isUrgent() ? '[URGENT PORT CALL] ' : '';

        return new Envelope(
            subject: "{$flag}New {$this->inquiry->kindLabel()} {$this->inquiry->ticket_id} — {$this->inquiry->headline()}",
            replyTo: [new Address($this->inquiry->email, $this->inquiry->contact_name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.rfq.alert', with: [
            'i' => $this->inquiry,
            'adminUrl' => route('admin.inquiries.show', $this->inquiry),
            'whatsappUrl' => app(WhatsAppNotificationService::class)->adminClientLink($this->inquiry),
        ]);
    }

    /** @return list<Attachment> */
    public function attachments(): array
    {
        $path = $this->inquiry->attachment_path;
        $disk = config('hmx.rfq.attachment_disk');
        if ($path === null || ! Storage::disk($disk)->exists($path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk($disk, $path)
                ->as($this->inquiry->attachment_original_name ?? basename($path))
                ->withMime($this->inquiry->attachment_mime ?? 'application/octet-stream'),
        ];
    }
}

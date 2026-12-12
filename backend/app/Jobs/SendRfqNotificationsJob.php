<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\RfqAlertMail;
use App\Mail\RfqReceivedMail;
use App\Models\Inquiry;
use App\Services\InquiryNotificationService;
use App\Services\InquiryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Client confirmation (with ticket ID) + internal RFQ alert. Each half is
 * idempotent via its *_notified_at timestamp, so a retry never double-sends.
 */
class SendRfqNotificationsJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(public int $inquiryId) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 120, 300, 900];
    }

    public function handle(InquiryNotificationService $notifications, InquiryService $inquiries): void
    {
        $inquiry = Inquiry::find($this->inquiryId);
        if ($inquiry === null) {
            return;
        }

        if ($inquiry->team_notified_at === null) {
            $to = $notifications->teamAddress();
            Mail::to($to)->send(new RfqAlertMail($inquiry));
            $inquiry->forceFill(['team_notified_at' => now()])->save();
            $inquiries->log($inquiry, 'email_sent', null, ['note' => "RFQ alert emailed to {$to}."]);
        }

        if ($inquiry->client_notified_at === null && $notifications->clientConfirmationEnabled()) {
            Mail::to($inquiry->email, $inquiry->contact_name)->send(new RfqReceivedMail($inquiry));
            $inquiry->forceFill(['client_notified_at' => now()])->save();
            $inquiries->log($inquiry, 'email_sent', null, [
                'note' => "Ticket confirmation emailed to {$inquiry->email}.",
                'client_notified' => true,
            ]);
        }
    }

    /** All retries exhausted (SMTP down, bad credentials…): surface it on the RFQ audit trail. */
    public function failed(?Throwable $e): void
    {
        $inquiry = Inquiry::find($this->inquiryId);
        if ($inquiry === null) {
            return;
        }

        app(InquiryService::class)->log($inquiry, 'email_failed', null, [
            'note' => 'RFQ notification email could not be sent: '.Str::limit((string) $e?->getMessage(), 300),
        ]);
    }
}

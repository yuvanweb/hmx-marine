<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\InquiryStatus;
use App\Mail\RfqStatusUpdateMail;
use App\Models\Inquiry;
use App\Models\InquiryActivity;
use App\Services\InquiryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SendStatusUpdateEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(public int $inquiryId, public int $activityId) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 120, 300, 900];
    }

    public function handle(InquiryService $inquiries): void
    {
        $inquiry = Inquiry::find($this->inquiryId);
        $activity = InquiryActivity::find($this->activityId);
        if ($inquiry === null || $activity === null || ($activity->meta['email_sent_at'] ?? null)) {
            return;
        }

        $status = InquiryStatus::from((string) $activity->to_status);
        // The activity note is internal-only; the client receives the status template.
        Mail::to($inquiry->email, $inquiry->contact_name)->send(new RfqStatusUpdateMail($inquiry, $status));

        $activity->forceFill(['meta' => [...($activity->meta ?? []), 'email_sent_at' => now()->toIso8601String()]])->save();
        $inquiries->log($inquiry, 'email_sent', null, [
            'note' => "Status update “{$status->label()}” emailed to {$inquiry->email}.",
            'client_notified' => true,
        ]);
    }

    /** All retries exhausted: surface the failure on the RFQ audit trail. */
    public function failed(?Throwable $e): void
    {
        $inquiry = Inquiry::find($this->inquiryId);
        if ($inquiry === null) {
            return;
        }

        app(InquiryService::class)->log($inquiry, 'email_failed', null, [
            'note' => 'Status update email could not be sent: '.Str::limit((string) $e?->getMessage(), 300),
        ]);
    }
}

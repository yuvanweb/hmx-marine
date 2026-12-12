<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendRfqNotificationsJob;
use App\Jobs\SendStatusUpdateEmailJob;
use App\Models\GlobalSetting;
use App\Models\Inquiry;
use App\Models\InquiryActivity;

/**
 * Dispatches RFQ emails through the queue so the API responds immediately.
 */
final class InquiryNotificationService
{
    public function rfqReceived(Inquiry $inquiry): void
    {
        SendRfqNotificationsJob::dispatch($inquiry->id)->afterCommit();
    }

    public function statusUpdated(Inquiry $inquiry, InquiryActivity $activity): void
    {
        SendStatusUpdateEmailJob::dispatch($inquiry->id, $activity->id)->afterCommit();
    }

    public function teamAddress(): string
    {
        return (string) (GlobalSetting::get('rfq_alert_email') ?: config('hmx.alert_email'));
    }

    public function clientConfirmationEnabled(): bool
    {
        return (bool) GlobalSetting::get('rfq_client_confirmation', true);
    }
}

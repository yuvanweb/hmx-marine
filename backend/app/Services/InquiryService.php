<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\InquiryActivity;
use App\Models\TicketSequence;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * RFQ lifecycle: intake, 7-stage status pipeline, notes, assignment, audit trail.
 */
final class InquiryService
{
    public function __construct(private readonly InquiryNotificationService $notifications) {}

    /**
     * @param  array<string, mixed>  $data  validated StoreInquiryRequest data
     * @param  array{ip?: string|null, user_agent?: string|null}  $meta
     */
    public function submit(array $data, ?UploadedFile $attachment, array $meta = []): Inquiry
    {
        $storedPath = null;
        if ($attachment !== null) {
            $ext = strtolower($attachment->getClientOriginalExtension());
            $storedPath = Storage::disk(config('hmx.rfq.attachment_disk'))->putFileAs(
                'rfq-attachments/'.now()->format('Y/m'),
                $attachment,
                Str::uuid()->toString().'.'.$ext,
            );
        }

        try {
            $inquiry = DB::transaction(function () use ($data, $attachment, $storedPath, $meta): Inquiry {
                $inquiry = Inquiry::create([
                    ...$data,
                    'ticket_id' => TicketSequence::nextTicketId(),
                    'status' => InquiryStatus::NewRfq,
                    'status_changed_at' => now(),
                    'attachment_path' => $storedPath,
                    'attachment_original_name' => $attachment ? Str::limit(
                        preg_replace('/[^\w.\- ()]+/u', '_', $attachment->getClientOriginalName()) ?? 'requisition', 180, ''
                    ) : null,
                    'attachment_mime' => $attachment?->getMimeType(),
                    'ip_address' => $meta['ip'] ?? null,
                    'user_agent' => isset($meta['user_agent']) ? Str::limit((string) $meta['user_agent'], 250, '') : null,
                ]);

                $this->log($inquiry, 'created', null, [
                    'to_status' => InquiryStatus::NewRfq->value,
                    'note' => 'RFQ received via '.($data['source'] ?? 'website').'.',
                ]);

                return $inquiry;
            });
        } catch (\Throwable $e) {
            if ($storedPath !== null) {
                Storage::disk(config('hmx.rfq.attachment_disk'))->delete($storedPath);
            }
            throw $e;
        }

        $this->notifications->rfqReceived($inquiry);

        return $inquiry;
    }

    public function changeStatus(Inquiry $inquiry, InquiryStatus $to, User $by, ?string $note, bool $notifyClient): InquiryActivity
    {
        $from = $inquiry->status;

        $activity = DB::transaction(function () use ($inquiry, $to, $by, $note, $notifyClient, $from): InquiryActivity {
            $inquiry->forceFill(['status' => $to, 'status_changed_at' => now()])->save();

            return $this->log($inquiry, 'status_changed', $by, [
                'from_status' => $from->value,
                'to_status' => $to->value,
                'note' => $note,
                'client_notified' => $notifyClient,
            ]);
        });

        if ($notifyClient) {
            $this->notifications->statusUpdated($inquiry, $activity);
        }

        return $activity;
    }

    public function addNote(Inquiry $inquiry, User $by, string $note): InquiryActivity
    {
        return $this->log($inquiry, 'note', $by, ['note' => $note]);
    }

    public function assign(Inquiry $inquiry, ?User $engineer, User $by): InquiryActivity
    {
        $inquiry->forceFill(['assigned_to' => $engineer?->id])->save();

        return $this->log($inquiry, 'assigned', $by, [
            'note' => $engineer ? "Assigned to {$engineer->name}." : 'Assignment cleared.',
            'meta' => ['user_id' => $engineer?->id],
        ]);
    }

    public function logWhatsApp(Inquiry $inquiry, User $by, InquiryStatus $template): InquiryActivity
    {
        return $this->log($inquiry, 'whatsapp_opened', $by, [
            'note' => "WhatsApp opened with “{$template->label()}” template.",
            'meta' => ['template' => $template->value],
        ]);
    }

    /** @param  array<string, mixed>  $attributes */
    public function log(Inquiry $inquiry, string $type, ?User $by, array $attributes = []): InquiryActivity
    {
        return $inquiry->activities()->create([
            'user_id' => $by?->id,
            'type' => $type,
            'created_at' => now(),
            ...$attributes,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ClientRole;
use App\Enums\InquiryStatus;
use App\Enums\Urgency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'ticket_id', 'contact_name', 'role', 'company', 'email', 'phone',
    'vessel_name', 'imo_number', 'port_of_call', 'eta', 'urgency',
    'category', 'service_id', 'items', 'message',
    'attachment_path', 'attachment_original_name', 'attachment_mime',
    'status', 'assigned_to', 'status_changed_at',
    'source', 'source_page', 'ip_address', 'user_agent',
    'client_notified_at', 'team_notified_at',
])]
class Inquiry extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'role' => ClientRole::class,
            'urgency' => Urgency::class,
            'status' => InquiryStatus::class,
            'eta' => 'date',
            'items' => 'array',
            'status_changed_at' => 'datetime',
            'client_notified_at' => 'datetime',
            'team_notified_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'ticket_id';
    }

    /** @return BelongsTo<User, $this> */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return HasMany<InquiryActivity, $this> */
    public function activities(): HasMany
    {
        return $this->hasMany(InquiryActivity::class)->latest('created_at')->latest('id');
    }

    public function isUrgent(): bool
    {
        return $this->urgency === Urgency::UrgentPortCall;
    }

    /** A general enquiry (role "Other") carries no vessel or port-call details. */
    public function isGeneralEnquiry(): bool
    {
        return $this->role === ClientRole::Other || blank($this->vessel_name);
    }

    /** "RFQ" or "Enquiry" — used in subjects, headings and messages. */
    public function kindLabel(): string
    {
        return $this->isGeneralEnquiry() ? 'Enquiry' : 'RFQ';
    }

    /** Short subject: "MT Example Star @ Jebel Ali" or "General enquiry". */
    public function headline(): string
    {
        if ($this->isGeneralEnquiry()) {
            return 'General enquiry';
        }

        return $this->vessel_name.($this->port_of_call ? ' @ '.$this->port_of_call : '');
    }
}

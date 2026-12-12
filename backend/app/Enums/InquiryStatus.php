<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * 7-stage Vessel & Port-Call RFQ pipeline.
 */
enum InquiryStatus: string
{
    case NewRfq = 'new_rfq';
    case EngineerAssigned = 'engineer_assigned';
    case AssessmentSurvey = 'assessment_survey';
    case QuotationSent = 'quotation_sent';
    case PoConfirmed = 'po_confirmed';
    case Completed = 'completed';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::NewRfq => 'New RFQ',
            self::EngineerAssigned => 'Engineer Assigned',
            self::AssessmentSurvey => 'Assessment / Survey',
            self::QuotationSent => 'Quotation Sent',
            self::PoConfirmed => 'PO Confirmed',
            self::Completed => 'Completed',
            self::Closed => 'Closed',
        };
    }

    /** 1-based position in the pipeline. */
    public function stage(): int
    {
        return array_search($this, self::cases(), true) + 1;
    }

    /**
     * Pre-filled WhatsApp / email wording the admin sends the client on this stage.
     * Placeholders: {name}, {ticket}, {vessel}, {port}.
     */
    public function clientTemplate(): string
    {
        return match ($this) {
            self::NewRfq => 'Dear {name}, HMX Marine has received RFQ {ticket} for {vessel} at {port}. Our port desk is reviewing the requisition.',
            self::EngineerAssigned => 'Dear {name}, an HMX Marine engineer has been assigned to RFQ {ticket} ({vessel}, {port}). We will confirm attendance details shortly.',
            self::AssessmentSurvey => 'Dear {name}, assessment / survey is under way for RFQ {ticket} on {vessel} at {port}. Findings will follow in our report.',
            self::QuotationSent => 'Dear {name}, our quotation for RFQ {ticket} ({vessel}) has been sent to your email. Please review and confirm the PO.',
            self::PoConfirmed => 'Dear {name}, thank you — PO for RFQ {ticket} ({vessel}) is confirmed. We are planning attendance / delivery at {port}.',
            self::Completed => 'Dear {name}, works / supply for RFQ {ticket} on {vessel} are completed. Test reports and delivery documents will follow.',
            self::Closed => 'Dear {name}, RFQ {ticket} for {vessel} is now closed. Thank you for working with HMX Marine.',
        };
    }

    /** @return array<string, string> value => label */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}

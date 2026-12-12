<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InquiryStatus;
use App\Models\GlobalSetting;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * WhatsApp messaging for the RFQ CRM.
 *
 * Primary channel: wa.me deep links (no credentials needed) — opened by the client
 * after submitting, and by admins from the Inquiry Detail screen.
 * Optional channel: WhatsApp Cloud API, enabled once WHATSAPP_CLOUD_TOKEN and
 * WHATSAPP_CLOUD_PHONE_NUMBER_ID are set. Note that the Cloud API only allows
 * free-form text inside a 24-hour customer-service window; outside it, an
 * approved template is required (see sendTemplate()).
 */
final class WhatsAppNotificationService
{
    /** Digits only, international format without "+" — the format wa.me requires. */
    public static function normalizeNumber(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        return strlen($digits) >= 7 && strlen($digits) <= 15 ? $digits : null;
    }

    public function link(?string $phone, string $message): ?string
    {
        $number = self::normalizeNumber($phone);

        return $number === null ? null : 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    /** Company desk number from CMS settings. */
    public function deskNumber(): string
    {
        return (string) (GlobalSetting::get('whatsapp_phone_number') ?: GlobalSetting::get('company_phone', '971568177357'));
    }

    /** Message the client sends to HMX right after submitting an RFQ. */
    public function rfqSummaryMessage(Inquiry $inquiry): string
    {
        $vessel = $inquiry->isGeneralEnquiry() ? [] : [
            "Vessel: {$inquiry->vessel_name}".($inquiry->imo_number ? " (IMO {$inquiry->imo_number})" : ''),
            "Port: {$inquiry->port_of_call}".($inquiry->eta ? ', ETA '.$inquiry->eta->format('d M Y') : ''),
            "Urgency: {$inquiry->urgency->label()}",
        ];
        $lines = [
            "{$inquiry->kindLabel()} {$inquiry->ticket_id} — HMX Marine",
            ...$vessel,
            "Category: {$inquiry->category}",
            'Request: '.mb_strimwidth(preg_replace('/\s+/', ' ', $inquiry->message) ?? '', 0, 300, '…'),
            "Contact: {$inquiry->contact_name}, {$inquiry->role->label()}".($inquiry->company ? ", {$inquiry->company}" : ''),
        ];

        return implode("\n", $lines);
    }

    public function clientRfqLink(Inquiry $inquiry): ?string
    {
        return $this->link($this->deskNumber(), $this->rfqSummaryMessage($inquiry));
    }

    /** Status-specific template the admin sends to the client. */
    public function statusMessage(Inquiry $inquiry, ?InquiryStatus $status = null): string
    {
        $status ??= $inquiry->status;

        $template = $status->clientTemplate();
        if ($inquiry->isGeneralEnquiry()) {
            // No vessel / port on a general enquiry: drop those phrases and say "enquiry" instead of "RFQ".
            $template = (string) preg_replace(
                ['/\s*\(\{vessel\}(, \{port\})?\)/', '/\s+(?:for|on) \{vessel\}(?: at \{port\})?/', '/\s+at \{port\}/'],
                '',
                $template,
            );
            $template = str_replace(['RFQ {ticket}', 'reviewing the requisition'], ['enquiry {ticket}', 'reviewing your enquiry'], $template);
        }

        return strtr($template, [
            '{name}' => $inquiry->contact_name,
            '{ticket}' => $inquiry->ticket_id,
            '{vessel}' => $inquiry->vessel_name,
            '{port}' => $inquiry->port_of_call,
        ])."\n\n— HMX Marine Port Desk";
    }

    public function adminClientLink(Inquiry $inquiry, ?InquiryStatus $status = null): ?string
    {
        return $this->link($inquiry->phone, $this->statusMessage($inquiry, $status));
    }

    public function cloudApiConfigured(): bool
    {
        return filled(config('hmx.whatsapp.cloud_token')) && filled(config('hmx.whatsapp.cloud_phone_number_id'));
    }

    /** Free-form text via Cloud API (valid only inside the 24h service window). */
    public function sendText(string $to, string $body): bool
    {
        return $this->post([
            'messaging_product' => 'whatsapp',
            'to' => self::normalizeNumber($to),
            'type' => 'text',
            'text' => ['preview_url' => false, 'body' => mb_substr($body, 0, 4096)],
        ]);
    }

    /**
     * Approved template via Cloud API.
     *
     * @param  list<string>  $bodyParams
     */
    public function sendTemplate(string $to, string $template, array $bodyParams = [], string $language = 'en'): bool
    {
        return $this->post([
            'messaging_product' => 'whatsapp',
            'to' => self::normalizeNumber($to),
            'type' => 'template',
            'template' => [
                'name' => $template,
                'language' => ['code' => $language],
                'components' => $bodyParams === [] ? [] : [[
                    'type' => 'body',
                    'parameters' => array_map(fn (string $p) => ['type' => 'text', 'text' => $p], $bodyParams),
                ]],
            ],
        ]);
    }

    private function post(array $payload): bool
    {
        if (! $this->cloudApiConfigured() || empty($payload['to'])) {
            return false;
        }

        $url = sprintf(
            'https://graph.facebook.com/%s/%s/messages',
            config('hmx.whatsapp.cloud_api_version'),
            config('hmx.whatsapp.cloud_phone_number_id'),
        );

        try {
            return Http::timeout(10)
                ->withToken((string) config('hmx.whatsapp.cloud_token'))
                ->post($url, $payload)
                ->successful();
        } catch (Throwable $e) {
            Log::warning('WhatsApp Cloud API send failed', ['error' => $e->getMessage()]);

            return false;
        }
    }
}

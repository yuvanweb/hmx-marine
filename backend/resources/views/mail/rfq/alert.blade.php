<x-mail-layout :title="'New '.$i->kindLabel().' '.$i->ticket_id">
  @if ($i->isUrgent())
    <p style="margin:0 0 14px;padding:10px 12px;background:#0B1F3A;color:#ED9936;font-weight:700;font-size:13px;letter-spacing:1px;text-transform:uppercase;border-left:4px solid #ED9936;">24/7 Urgent Port Call</p>
  @endif
  <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#9A5208;font-weight:600;">New {{ $i->isGeneralEnquiry() ? 'general enquiry' : 'RFQ' }}</p>
  <h1 style="margin:0 0 16px;font-family:Barlow,Arial,sans-serif;font-size:26px;line-height:32px;color:#0B1F3A;">{{ $i->ticket_id }} — {{ $i->isGeneralEnquiry() ? $i->contact_name : $i->vessel_name }}</h1>

  @include('mail.partials.rfq-table', ['i' => $i, 'full' => true])

  <p style="margin:0 0 6px;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#64748B;font-weight:600;">Message</p>
  <div style="margin:0 0 22px;padding:12px;border:1px solid #E2E8F0;background:#F8FAFC;font-size:14px;line-height:21px;white-space:pre-wrap;">{{ $i->message }}</div>

  <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 22px;"><tr>
    <td style="background:#0B1F3A;"><a href="{{ $adminUrl }}" style="display:inline-block;padding:12px 18px;font-weight:600;font-size:14px;color:#FFFFFF;text-decoration:none;">Open in CRM</a></td>
    @if ($whatsappUrl)
      <td style="width:10px;"></td>
      <td style="background:#ED9936;"><a href="{{ $whatsappUrl }}" style="display:inline-block;padding:12px 18px;font-weight:600;font-size:14px;color:#0B1F3A;text-decoration:none;">WhatsApp client</a></td>
    @endif
  </tr></table>
  <p style="margin:0 0 18px;font-size:12px;color:#64748B;">Submitted {{ $i->created_at?->format('d M Y H:i') }} ({{ config('app.timezone') }}) · source: {{ $i->source }}{{ $i->source_page ? ' · '.$i->source_page : '' }}</p>
</x-mail-layout>

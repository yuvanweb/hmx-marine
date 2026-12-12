<x-mail-layout :title="$i->kindLabel().' '.$i->ticket_id">
  <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#9A5208;font-weight:600;">{{ $i->kindLabel() }} received</p>
  <h1 style="margin:0 0 14px;font-family:Barlow,Arial,sans-serif;font-size:26px;line-height:32px;color:#0B1F3A;">{{ $i->ticket_id }}</h1>
  <p style="margin:0 0 18px;font-size:15px;line-height:23px;">
    @if ($i->isGeneralEnquiry())
      Dear {{ $i->contact_name }}, thank you — HMX Marine has logged your enquiry.
      The relevant team will review it and reply by email or phone.
    @else
      Dear {{ $i->contact_name }}, thank you — the HMX Marine port desk has logged your request for
      <strong>{{ $i->vessel_name }}</strong> at <strong>{{ $i->port_of_call }}</strong>.
      @if ($i->isUrgent())
        It is flagged as an <strong>urgent port call</strong>; the duty engineer will contact you directly.
      @else
        An engineer will review the scope and reply with next steps.
      @endif
    @endif
    Please quote <strong>{{ $i->ticket_id }}</strong> in any follow-up.
  </p>

  @include('mail.partials.rfq-table', ['i' => $i, 'full' => false])

  @if ($whatsappUrl)
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 22px;"><tr>
      <td style="background:#ED9936;">
        <a href="{{ $whatsappUrl }}" style="display:inline-block;padding:12px 20px;font-weight:600;font-size:14px;color:#0B1F3A;text-decoration:none;">Send this {{ $i->isGeneralEnquiry() ? 'enquiry' : 'RFQ' }} to our WhatsApp desk</a>
      </td>
    </tr></table>
  @endif

  <p style="margin:0 0 20px;font-size:14px;line-height:21px;color:#64748B;">
    24/7 port desk: {{ $phoneDisplay }} (phone &amp; WhatsApp).
  </p>
</x-mail-layout>

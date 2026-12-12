@php
    $rows = $i->isGeneralEnquiry()
        ? ['Ticket' => $i->ticket_id, 'Type' => 'General enquiry', 'Category' => $i->category]
        : [
            'Ticket' => $i->ticket_id,
            'Vessel' => $i->vessel_name.($i->imo_number ? ' · IMO '.$i->imo_number : ''),
            'Port of call' => $i->port_of_call,
            'ETA' => $i->eta?->format('d M Y') ?? '—',
            'Urgency' => $i->urgency->label(),
            'Category' => $i->category,
        ];
    if (! empty($full)) {
        $rows = array_merge($rows, [
            'Contact' => $i->contact_name.' — '.$i->role->label(),
            'Company' => $i->company ?: '—',
            'Email' => $i->email,
            'Phone / WhatsApp' => $i->phone,
            'Requisition file' => $i->attachment_original_name ?: 'None',
        ]);
    }
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #E2E8F0;border-collapse:collapse;font-size:14px;margin:0 0 20px;">
  @foreach ($rows as $label => $value)
    <tr>
      <th align="left" style="width:38%;padding:9px 12px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;font-weight:600;color:#64748B;font-size:12px;text-transform:uppercase;letter-spacing:.6px;">{{ $label }}</th>
      <td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0B1F3A;font-weight:500;">{{ $value }}</td>
    </tr>
  @endforeach
  @if (! empty($i->items))
    <tr>
      <th align="left" valign="top" style="padding:9px 12px;background:#F8FAFC;font-weight:600;color:#64748B;font-size:12px;text-transform:uppercase;letter-spacing:.6px;">Catalog items</th>
      <td style="padding:9px 12px;color:#0B1F3A;">
        @foreach ($i->items as $item)
          {{ $item['qty'] ?? 1 }} × {{ $item['name'] ?? '' }}<br>
        @endforeach
      </td>
    </tr>
  @endif
</table>

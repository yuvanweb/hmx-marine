<x-mail-layout :title="$i->ticket_id.' — '.$status->label()">
  <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#9A5208;font-weight:600;">Status update · {{ $i->ticket_id }}</p>
  <h1 style="margin:0 0 16px;font-family:Barlow,Arial,sans-serif;font-size:26px;line-height:32px;color:#0B1F3A;">{{ $status->label() }}</h1>

  <p style="margin:0 0 20px;font-size:15px;line-height:23px;white-space:pre-line;">{{ $statusText }}</p>

  {{-- Numbers only, so the 7 stages fit a 320px phone without breaking words; the h1 names the current stage. --}}
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 6px;font-size:12px;line-height:16px;table-layout:fixed;">
    <tr>
      @foreach ($stages as $stage)
        @php $done = $stage->stage() <= $status->stage(); @endphp
        <td align="center" title="{{ $stage->label() }}" style="padding:7px 1px 0;border-top:4px solid {{ $done ? '#ED9936' : '#E2E8F0' }};color:{{ $done ? '#0B1F3A' : '#64748B' }};font-weight:{{ $stage === $status ? '700' : '500' }};">
          {{ str_pad((string) $stage->stage(), 2, '0', STR_PAD_LEFT) }}
        </td>
      @endforeach
    </tr>
  </table>
  <p style="margin:0 0 22px;font-size:12px;color:#64748B;">Stage {{ $status->stage() }} of {{ count($stages) }}@isset($stages[$status->stage()]) · next: {{ $stages[$status->stage()]->label() }}@endisset</p>

  @include('mail.partials.rfq-table', ['i' => $i, 'full' => false])

  <p style="margin:0 0 20px;font-size:14px;line-height:21px;color:#64748B;">Questions? Reply to this email or call the 24/7 port desk on {{ $phoneDisplay }}.</p>
</x-mail-layout>

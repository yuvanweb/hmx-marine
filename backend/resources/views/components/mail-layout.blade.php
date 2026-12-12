<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>{{ $title ?? 'HMX Marine' }}</title>
</head>
<body style="margin:0;padding:0;background:#F8FAFC;font-family:Inter,Segoe UI,Helvetica,Arial,sans-serif;color:#1E293B;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;">
  <tr><td align="center" style="padding:24px 12px;">
    <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#FFFFFF;border:1px solid #E2E8F0;">
      <tr>
        <td style="background:#0B1F3A;padding:18px 24px;border-bottom:3px solid #ED9936;">
          <span style="font-family:Barlow,Arial,sans-serif;font-weight:700;font-size:20px;letter-spacing:.5px;color:#FFFFFF;"><span style="color:#ED9936;">H</span>MX MARINE</span>
          <span style="display:block;font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:#94A3B8;margin-top:2px;">Humaex Shipping Services LLC · 24/7 Port Desk</span>
        </td>
      </tr>
      <tr><td style="padding:28px 24px 8px;">
        {{ $slot }}
      </td></tr>
      <tr>
        <td style="padding:16px 24px 22px;border-top:1px solid #E2E8F0;font-size:12px;line-height:18px;color:#64748B;">
          @php
              $brand = \App\Models\GlobalSetting::get('company_brand', 'HMX Marine');
              $company = \App\Models\GlobalSetting::get('company_name', 'Humaex Shipping Services LLC');
              $email = \App\Models\GlobalSetting::get('company_email', 'Info@hmxmarine.com');
              $phone = \App\Models\GlobalSetting::get('company_phone_display', '+971-56 81 77 357');
          @endphp
          {{ $brand }} — {{ $company }}<br>
          Marine Electricals &amp; Automation · Vessel Inspection &amp; Survey · Spare Parts &amp; Ship Stores<br>
          {{ $email }} · {{ $phone }}
        </td>
      </tr>
    </table>
  </td></tr>
</table>
</body>
</html>

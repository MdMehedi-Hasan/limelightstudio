@php
    $C = ['maroon' => '#2a0810', 'wine' => '#8a1c2c', 'gold' => '#c9a24a', 'cream' => '#fbf7f1', 'ink' => '#2b1a1d', 'mute' => '#7a6a6c', 'line' => '#eadfd3'];
    $FONT = "'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif";
    $site = rtrim(config('app.url'), '/');
@endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:{{ $C['cream'] }}">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{{ $C['cream'] }}"><tr><td align="center" style="padding:28px 12px">
 <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid {{ $C['line'] }};border-radius:10px;overflow:hidden">
  <tr><td align="center" style="background:{{ $C['maroon'] }};padding:26px 20px 22px">
   <img src="{{ $site }}/images/logo.png" width="72" alt="Limelight Studio" style="display:block;height:auto;border:0">
  </td></tr>
  <tr><td style="height:3px;background:{{ $C['gold'] }};line-height:3px;font-size:0">&nbsp;</td></tr>
  <tr><td style="padding:30px 30px 8px;font-family:{!! $FONT !!};color:{{ $C['ink'] }}">
   <h1 style="margin:0 0 16px;font-family:Georgia,{!! $FONT !!};font-size:24px;line-height:1.3;color:{{ $C['wine'] }};font-weight:600">{{ $title }}</h1>
   @yield('body')
  </td></tr>
  <tr><td style="padding:18px 30px 26px;font-family:{!! $FONT !!};font-size:12.5px;line-height:1.6;color:{{ $C['mute'] }};border-top:1px solid {{ $C['line'] }}">
   <b style="color:{{ $C['ink'] }}">Limelight Studio</b> · Baridhara DOHS, Dhaka<br>
   <a href="{{ $site }}" style="color:{{ $C['wine'] }};text-decoration:none">{{ preg_replace('#^https?://#', '', $site) }}</a> ·
   <a href="https://www.facebook.com/limelightsk" style="color:{{ $C['wine'] }};text-decoration:none">Facebook</a> · 01835-951645
  </td></tr>
 </table>
</td></tr></table></body></html>

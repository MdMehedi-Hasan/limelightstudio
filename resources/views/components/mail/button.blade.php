@props(['href', 'full' => false])
<table role="presentation" @if($full) width="100%" @endif cellpadding="0" cellspacing="0" style="margin:8px 0 18px"><tr><td align="center" style="background:#8a1c2c;border-radius:6px">
 <a href="{{ $href }}" style="display:{{ $full ? 'block' : 'inline-block' }};padding:{{ $full ? '15px' : '13px' }} 26px;font-family:'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;font-size:{{ $full ? '16px' : '15px' }};font-weight:600;color:#ffffff;text-decoration:none;text-align:center">{{ $slot }}</a>
</td></tr></table>

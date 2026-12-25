@props(['rows'])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:4px 0 20px;border:1px solid #eadfd3;border-radius:8px;border-collapse:separate;background:#fbf7f1">
@foreach($rows as $i => [$k, $v])
 <tr><td style="padding:10px 14px;font-size:13.5px;color:#7a6a6c;width:38%;{{ $i ? 'border-top:1px solid #eadfd3;' : '' }}">{{ $k }}</td>
  <td style="padding:10px 14px;font-size:14.5px;color:#2b1a1d;font-weight:600;{{ $i ? 'border-top:1px solid #eadfd3;' : '' }}">{{ $v }}</td></tr>
@endforeach
</table>

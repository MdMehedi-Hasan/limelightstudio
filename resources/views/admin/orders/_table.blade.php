@php($compact = $compact ?? false)
@if($orders->isEmpty())
 <p class="empty">No orders found.</p>
@else
<div class="scroll"><table class="stack">
 <thead><tr><th>Order</th><th>Customer</th><th>Package</th>@unless($compact)<th>Payment</th>@endunless<th>Status</th>@unless($compact)<th></th>@endunless</tr></thead>
 <tbody>
 @foreach($orders as $o)
  <tr>
   <td data-l="Order"><div><a href="{{ route('admin.orders.show', $o) }}"><b>{{ $o->code }}</b></a></div><div class="muted small">{{ $o->created_at->timezone('Asia/Dhaka')->format('d M, h:i A') }}</div></td>
   <td data-l="Customer"><div>{{ $o->name }}</div><div class="muted small">{{ $compact ? ($o->method ?? 'Not paid yet') : $o->phone }}</div></td>
   <td data-l="Package"><div>{{ $o->package_name }}</div><div class="muted small">৳{{ number_format($o->amount) }}</div></td>
   @unless($compact)<td data-l="Payment"><div>{{ $o->method ?? '—' }}</div><div class="muted small">{{ $o->trx_id ?? 'No payment yet' }}</div></td>@endunless
   <td data-l="Status"><div><span class="badge b-{{ $o->status }}">{{ \App\Models\Order::label($o->status) }}</span>@if($o->status === 'approved' && !$compact)<div class="muted small" style="margin-top:4px">{{ $o->download_count }}/{{ \App\Models\Order::MAX_DOWNLOADS }} downloads</div>@endif</div></td>
   @unless($compact)<td data-l=""><div><a class="btn ghost sm" href="{{ route('admin.orders.show', $o) }}">{{ $o->status === 'pending' ? 'Review' : ($o->status === 'unpaid' ? 'Follow up' : 'Open') }}</a></div></td>@endunless
  </tr>
 @endforeach
 </tbody>
</table></div>
@endif

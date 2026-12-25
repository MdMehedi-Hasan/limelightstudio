@if($orders->isEmpty())
 <p class="muted">Kono order nei.</p>
@else
<div class="scroll"><table class="stack">
 <thead><tr><th>Order</th><th>Customer</th><th>Package</th><th>Payment</th><th>Status</th><th></th></tr></thead>
 <tbody>
 @foreach($orders as $o)
  <tr>
   <td data-l="Order"><div><a href="{{ route('admin.orders.show', $o) }}"><b>{{ $o->code }}</b></a></div><div class="muted small">{{ $o->created_at->timezone('Asia/Dhaka')->format('d M, h:i A') }}</div></td>
   <td data-l="Customer"><div>{{ $o->name }}</div><div class="muted small">{{ $o->phone }}</div></td>
   <td data-l="Package"><div>{{ $o->package_name }}</div><div class="muted small">৳{{ number_format($o->amount) }}</div></td>
   <td data-l="Payment"><div>{{ $o->method }}</div><div class="muted small">{{ $o->trx_id }}</div></td>
   <td data-l="Status"><div><span class="badge b-{{ $o->status }}">{{ ucfirst($o->status) }}</span></div></td>
   <td data-l=""><div><a class="btn ghost sm" href="{{ route('admin.orders.show', $o) }}">Open</a></div></td>
  </tr>
 @endforeach
 </tbody>
</table></div>
@endif

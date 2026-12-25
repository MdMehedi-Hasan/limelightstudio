@extends('admin.layout')
@section('title', $order->code)
@section('content')
<p style="margin:0 0 10px"><a href="{{ route('admin.orders.index') }}">← Orders</a></p>
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:18px">
 <h1 style="margin:0">{{ $order->code }}</h1><span class="badge b-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
</div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));align-items:start">
 <div class="grid">
  <div class="card">
   <h2>Order</h2>
   <dl class="kv">
    <dt>Package</dt><dd>{{ $order->package_name }}</dd>
    <dt>Amount</dt><dd>৳{{ number_format($order->amount) }}</dd>
    <dt>Method</dt><dd>{{ $order->method }}</dd>
    <dt>Sender</dt><dd>{{ $order->sender }}</dd>
    <dt>TrxID / Ref</dt><dd style="font-size:17px;color:var(--gold2)">{{ $order->trx_id }}</dd>
    <dt>Order time</dt><dd>{{ $order->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
   </dl>
  </div>
  <div class="card">
   <h2>Customer</h2>
   <dl class="kv">
    <dt>Name</dt><dd>{{ $order->name }}</dd>
    <dt>Email</dt><dd><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd>
    <dt>Phone</dt><dd><a href="tel:{{ $order->phone }}">{{ $order->phone }}</a> · <a href="https://wa.me/880{{ substr($order->phone, 1) }}" target="_blank" rel="noopener">WhatsApp</a></dd>
   </dl>
  </div>
  <div class="card">
   <h2>Action</h2>
   @if($order->status === 'pending')
    <p class="muted small">bKash/Nagad app ba bank statement e TrxID, amount ar sender mil korar por approve korun.</p>
    <form method="post" action="{{ route('admin.orders.approve', $order) }}" data-confirm="{{ $order->code }} approve korben? Customer er email e preset chole jabe." style="margin-bottom:16px">
     @csrf<button class="btn ok" type="submit" style="width:100%">✓ Approve — preset pathan</button>
    </form>
    <form method="post" action="{{ route('admin.orders.reject', $order) }}" class="grid" data-confirm="{{ $order->code }} reject korben? Customer ke email jabe.">
     @csrf
     <label>Reject er karon (customer email e dekhbe, optional)<textarea name="note" placeholder="jemon: TrxID mile ni / amount kom">{{ old('note') }}</textarea></label>
     <button class="btn bad" type="submit">✕ Reject</button>
    </form>
   @elseif($order->status === 'approved')
    <dl class="kv" style="margin-bottom:14px">
     <dt>Approved</dt><dd>{{ $order->approved_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
     <dt>Email gese</dt><dd>{{ $order->delivered_at ? $order->delivered_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : 'Na — Resend din' }}</dd>
     <dt>Link meyad</dt><dd>{{ $order->download_expires_at?->timezone('Asia/Dhaka')->format('d M Y') }} @if(!$order->canDownload())<span class="badge b-rejected">Sesh</span>@endif</dd>
     <dt>Download</dt><dd>{{ $order->download_count }} / {{ \App\Models\Order::MAX_DOWNLOADS }} bar</dd>
    </dl>
    <form method="post" action="{{ route('admin.orders.resend', $order) }}" data-confirm="Customer ke abar email pathaben? Download link notun kore chalu hobe.">
     @csrf<button class="btn ghost" type="submit">↻ Resend email + notun link</button>
    </form>
   @else
    <dl class="kv" style="margin-bottom:14px">
     <dt>Rejected</dt><dd>{{ $order->rejected_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
     <dt>Karon</dt><dd>{{ $order->note ?: '—' }}</dd>
    </dl>
    <form method="post" action="{{ route('admin.orders.approve', $order) }}" data-confirm="Bhul kore reject hoyechilo? Ekhon approve korle preset chole jabe.">
     @csrf<button class="btn ok" type="submit">✓ Tobuo approve korun</button>
    </form>
   @endif
  </div>
 </div>
 <div class="card">
  <h2>Payment screenshot</h2>
  <a href="{{ route('admin.orders.screenshot', $order) }}" target="_blank" rel="noopener"><img src="{{ route('admin.orders.screenshot', $order) }}" alt="Payment screenshot" style="width:100%;border-radius:6px;border:1px solid var(--line)"></a>
  <p class="muted small">Click korle boro kore khulbe.</p>
 </div>
</div>
@endsection

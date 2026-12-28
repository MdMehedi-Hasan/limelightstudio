@extends('admin.layout')
@section('title', $order->code)
@section('content')
<p style="margin:0 0 10px"><a href="{{ route('admin.orders.index') }}">← Back to orders</a></p>
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:18px">
 <h1 style="margin:0">{{ $order->code }}</h1><span class="badge b-{{ $order->status }}">{{ \App\Models\Order::label($order->status) }}</span>
</div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));align-items:start">
 <div class="grid">
  <div class="card">
   <h2>Order</h2>
   <dl class="kv">
    <dt>Package</dt><dd>{{ $order->package_name }}</dd>
    <dt>Amount</dt><dd>৳{{ number_format($order->amount) }}</dd>
    <dt>Method</dt><dd>{{ $order->method ?? '—' }}</dd>
    <dt>Sender</dt><dd>{{ $order->sender ?? '—' }}</dd>
    <dt>TrxID / Ref</dt><dd style="font-size:17px;color:var(--gold2)">{{ $order->trx_id ?? 'Not sent yet' }}</dd>
    <dt>Ordered</dt><dd>{{ $order->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
    @if($order->paid_at)<dt>Payment sent</dt><dd>{{ $order->paid_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>@endif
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
   @if($order->status === 'unpaid')
    <p class="muted small" style="margin-top:0">The customer placed this order but has not sent the payment details yet. A WhatsApp message often helps them finish.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
     <a class="btn" href="https://wa.me/880{{ substr($order->phone, 1) }}?text={{ rawurlencode('আসসালামু আলাইকুম '.$order->name.', Limelight Studio থেকে বলছি। আপনার প্রিসেট অর্ডার '.$order->code.' ('.$order->package_name.', ৳'.$order->amount.') এখনো পেমেন্টের অপেক্ষায় আছে। bKash/Nagad-এ Send Money করে Reference-এ '.$order->code.' লিখুন, তারপর TrxID পাঠিয়ে দিন। কোনো সমস্যা হলে জানাবেন।') }}" target="_blank" rel="noopener">WhatsApp reminder</a>
     <a class="btn ghost" href="tel:{{ $order->phone }}">Call</a>
    </div>
    <form method="post" action="{{ route('admin.orders.approve', $order) }}" data-confirm="Only do this if you have received ৳{{ number_format($order->amount) }} from {{ $order->name }} another way (e.g. on WhatsApp). The presets will be emailed to {{ $order->email }}." data-confirm-title="Approve {{ $order->code }} without payment details?" data-confirm-ok="Approve & send presets" data-confirm-tone="ok">
     @csrf<button class="btn ok" type="submit">✓ Payment received elsewhere — approve</button>
    </form>
   @elseif($order->status === 'pending')
    <p class="muted small">Approve only after the TrxID, amount and sender number match your bKash / Nagad app or bank statement.</p>
    <form method="post" action="{{ route('admin.orders.approve', $order) }}" data-confirm="The personal preset ZIP and download link will be emailed to {{ $order->email }}. Make sure the TrxID {{ $order->trx_id }} and ৳{{ number_format($order->amount) }} match your statement." data-confirm-title="Approve {{ $order->code }}?" data-confirm-ok="Approve & send presets" data-confirm-tone="ok" style="margin-bottom:16px">
     @csrf<button class="btn ok" type="submit" style="width:100%">✓ Approve and send presets</button>
    </form>
    <form method="post" action="{{ route('admin.orders.reject', $order) }}" class="grid" data-confirm="{{ $order->name }} will get an email saying the payment could not be verified, with the reason you wrote." data-confirm-title="Reject {{ $order->code }}?" data-confirm-ok="Reject order" data-confirm-tone="bad">
     @csrf
     <label>Reason for rejecting (shown in the customer's email, optional)<textarea name="note" placeholder="e.g. TrxID not found / amount too low">{{ old('note') }}</textarea></label>
     <button class="btn bad" type="submit">✕ Reject</button>
    </form>
   @elseif($order->status === 'approved')
    <dl class="kv" style="margin-bottom:14px">
     <dt>Approved</dt><dd>{{ $order->approved_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
     <dt>Email sent</dt><dd>{{ $order->delivered_at ? $order->delivered_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : 'Not sent — use Resend' }}</dd>
     <dt>Link expires</dt><dd>{{ $order->download_expires_at?->timezone('Asia/Dhaka')->format('d M Y') }} @if(!$order->canDownload())<span class="badge b-rejected">Expired</span>@endif</dd>
     <dt>Download</dt><dd>{{ $order->download_count }} / {{ \App\Models\Order::MAX_DOWNLOADS }} downloads</dd>
     @if($order->note)<dt>Note</dt><dd>{{ $order->note }}</dd>@endif
    </dl>
    <form method="post" action="{{ route('admin.orders.resend', $order) }}" data-confirm="A fresh download link (and the ZIP, if small enough) will be emailed to {{ $order->email }}. The download count resets." data-confirm-title="Resend presets?" data-confirm-ok="Resend email">
     @csrf<button class="btn ghost" type="submit">↻ Resend email with a new link</button>
    </form>
   @else
    <dl class="kv" style="margin-bottom:14px">
     <dt>Rejected</dt><dd>{{ $order->rejected_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</dd>
     <dt>Reason</dt><dd>{{ $order->note ?: '—' }}</dd>
    </dl>
    <form method="post" action="{{ route('admin.orders.approve', $order) }}" data-confirm="This order was rejected. Approving it now emails the presets to {{ $order->email }}." data-confirm-title="Approve {{ $order->code }} anyway?" data-confirm-ok="Approve & send presets" data-confirm-tone="ok">
     @csrf<button class="btn ok" type="submit">✓ Approve anyway</button>
    </form>
   @endif
  </div>
 </div>
 <div class="card">
  <h2>Payment screenshot</h2>
  @if(!$order->screenshot_path)
   <p class="muted small">No screenshot. It is optional now — check the TrxID {{ $order->trx_id ? '('.$order->trx_id.')' : '' }} in your bKash / Nagad / bank app.</p>
  @elseif($order->screenshotIsExternal())
   <p class="muted small">This order came from the old Google Sheet, so its screenshot is in Google Drive.</p>
   <a class="btn ghost" href="{{ $order->screenshot_path }}" target="_blank" rel="noopener">Open screenshot in Google Drive</a>
  @else
  <a href="{{ route('admin.orders.screenshot', $order) }}" target="_blank" rel="noopener"><img src="{{ route('admin.orders.screenshot', $order) }}" alt="Payment screenshot" style="width:100%;border-radius:6px;border:1px solid var(--line)"></a>
  <p class="muted small">Click to open full size.</p>
  @endif
 </div>
</div>
@endsection

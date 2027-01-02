@extends('admin.layout')
@section('title', 'Orders')
@section('content')
<div class="head">
 <div><h1>Orders</h1><p>Check the TrxID against your bKash / Nagad / bank statement, then approve to send the presets.</p></div>
</div>
<div class="grid stats" style="margin-bottom:16px">
 <div class="card stat"><span>Showing</span><b>{{ $orders->total() }}</b><em>{{ $status ? \App\Models\Order::label($status) : 'All' }} orders{{ request('q') || request('package') ? ' (filtered)' : '' }}</em></div>
 <div class="card stat {{ ($counts['pending'] ?? 0) ? 'alert' : '' }}"><span>Pending</span><b>{{ $counts['pending'] ?? 0 }}</b><em>৳{{ number_format($pendingValue) }} waiting</em></div>
 <div class="card stat"><span>Approved</span><b>{{ $counts['approved'] ?? 0 }}</b><em>৳{{ number_format($approvedValue) }} revenue</em></div>
 @if($counts['unpaid'] ?? 0)
 <a class="card stat" href="{{ route('admin.orders.index', ['status' => 'unpaid']) }}" style="text-decoration:none;color:inherit"><span>Not paid yet</span><b>{{ $counts['unpaid'] ?? 0 }}</b><em>৳{{ number_format($unpaidValue) }} — follow up on WhatsApp</em></a>
 @endif
 <div class="card stat"><span>Rejected</span><b>{{ $counts['rejected'] ?? 0 }}</b><em>Payment could not be verified</em></div>
</div>
<div class="tabs">
 <a href="{{ route('admin.orders.index', request()->except('status', 'page')) }}" class="{{ !$status ? 'on' : '' }}">All ({{ $counts->except('unpaid')->sum() }})</a>
 @foreach(['pending' => 'Pending', 'unpaid' => 'Not paid yet', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $k => $v)
  @continue($k === 'unpaid' && ! ($counts['unpaid'] ?? 0))
  <a href="{{ route('admin.orders.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $v }} ({{ $counts[$k] ?? 0 }})</a>
 @endforeach
</div>
<form class="toolbar" method="get">
 @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
 <input type="search" name="q" value="{{ request('q') }}" placeholder="Search order ID, name, phone, email or TrxID…">
 <select name="package"><option value="">All packages</option>@foreach($packages as $p)<option value="{{ $p->slug }}" @selected(request('package') === $p->slug)>{{ $p->name_en }}</option>@endforeach</select>
 <button class="btn" type="submit">Search</button>
 @if(request('q') || request('package'))<a class="btn ghost" href="{{ route('admin.orders.index', $status ? ['status' => $status] : []) }}">Clear</a>@endif
</form>
<div class="card">
 @include('admin.orders._table')
 @if($orders->hasPages())
 <div class="pager">
  @if($orders->previousPageUrl())<a class="btn ghost sm" href="{{ $orders->previousPageUrl() }}">← Previous</a>@endif
  <span class="muted small" style="align-self:center">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
  @if($orders->nextPageUrl())<a class="btn ghost sm" href="{{ $orders->nextPageUrl() }}">Next →</a>@endif
 </div>
 @endif
</div>
@endsection

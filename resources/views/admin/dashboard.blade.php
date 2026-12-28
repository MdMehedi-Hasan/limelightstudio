@extends('admin.layout')
@section('title', 'Overview')
@section('content')
@php
 $maxOrders = max(1, collect($days)->max('orders'));
 $chartOrders = collect($days)->sum('orders');
 $chartRevenue = collect($days)->sum('revenue');
 $monthDiff = $lastMonth ? round(($month - $lastMonth) * 100 / $lastMonth) : null;
 $totalPkgOrders = max(1, $packages->sum('orders'));
@endphp
<div class="head">
 <div><h1>Overview</h1><p>{{ now('Asia/Dhaka')->format('l, d F Y') }} · Lightroom preset sales at a glance</p></div>
 <a class="btn ghost sm" href="{{ route('admin.orders.index') }}">All orders →</a>
</div>

@if($pending)
<div class="flash error" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;border-color:rgba(231,181,73,.5);background:rgba(231,181,73,.08)">
 <span><b>{{ $pending }} {{ \Illuminate\Support\Str::plural('order', $pending) }} waiting for approval.</b> Oldest one came in {{ \App\Http\Controllers\Admin\DashboardController::ago($oldestPending) }}. Customers get their presets only after you approve.</span>
 <a class="btn sm" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Review now</a>
</div>
@endif

<div class="grid stats six" style="margin-bottom:16px">
 <a class="card stat {{ $pending ? 'alert' : '' }}" href="{{ route('admin.orders.index', ['status' => 'pending']) }}"><span>Pending approval</span><b>{{ $pending }}</b><em>{{ $pending ? 'Needs your action' : 'All caught up' }}</em></a>
 <div class="card stat"><span>Revenue this month</span><b>৳{{ number_format($month) }}</b><em>@if($monthDiff !== null){{ $monthDiff >= 0 ? '▲' : '▼' }} {{ abs($monthDiff) }}% vs last month (৳{{ number_format($lastMonth) }})@else Approved orders only @endif</em></div>
 <div class="card stat"><span>Total revenue</span><b>৳{{ number_format($revenue) }}</b><em>{{ $approved }} approved · avg ৳{{ number_format($avg) }}</em></div>
 <div class="card stat"><span>New orders</span><b>{{ $today }}</b><em>Today · {{ $week }} in the last 7 days @if($unpaid)· <a href="{{ route('admin.orders.index', ['status' => 'unpaid']) }}">{{ $unpaid }} not paid yet</a>@endif</em></div>
 <div class="card stat"><span>Approval rate</span><b>{{ $approvalRate === null ? '—' : $approvalRate.'%' }}</b><em>{{ $approved }} approved · {{ $rejected }} rejected</em></div>
 <div class="card stat"><span>Downloads</span><b>{{ $downloads }}</b><em>{{ $notDownloaded }} approved {{ \Illuminate\Support\Str::plural('buyer', $notDownloaded) }} not downloaded yet</em></div>
</div>

<div class="grid two" style="margin-bottom:16px;align-items:start">
 <div class="card">
  <div class="card-h"><h2>Last 30 days</h2><span class="muted small">{{ $chartOrders }} orders · ৳{{ number_format($chartRevenue) }} approved</span></div>
  <svg viewBox="0 0 600 190" width="100%" role="img" aria-label="Orders per day, last 30 days" style="display:block">
   @foreach([0, .5, 1] as $g)
    <line x1="0" x2="600" y1="{{ 160 - $g * 140 }}" y2="{{ 160 - $g * 140 }}" stroke="rgba(212,174,92,.15)"/>
    <text x="0" y="{{ 156 - $g * 140 }}" fill="#bfa99a" font-size="10">{{ round($g * $maxOrders, $maxOrders < 4 ? 1 : 0) }}</text>
   @endforeach
   @foreach($days as $i => $d)
    @php($h = $d['orders'] / $maxOrders * 140)
    <rect x="{{ 22 + $i * 19.2 }}" y="{{ 160 - $h }}" width="13" height="{{ max($h, $d['orders'] ? 2 : 0) }}" rx="2" fill="{{ $d['date']->isToday() ? '#f0d69a' : '#d4ae5c' }}"><title>{{ $d['date']->format('d M') }}: {{ $d['orders'] }} orders, ৳{{ number_format($d['revenue']) }} approved</title></rect>
    @if($i % 5 === 0 || $i === count($days) - 1)<text x="{{ 28.5 + $i * 19.2 }}" y="180" fill="#bfa99a" font-size="10" text-anchor="middle">{{ $d['date']->format('d M') }}</text>@endif
   @endforeach
  </svg>
  <p class="muted small" style="margin:6px 0 0">Bars show orders received per day. Hover a bar for that day's numbers.</p>
 </div>
 <div class="card">
  <div class="card-h"><h2>Payment methods</h2><span class="muted small">All orders</span></div>
  @if($total)
  <div class="list">
   @foreach(\App\Models\Order::METHODS as $m)
    @php($c = (int) ($methods[$m] ?? 0))
    <div class="row"><div class="top"><span>{{ $m }}</span><span class="muted">{{ $c }} · {{ round($c * 100 / $total) }}%</span></div><div class="bar"><i style="width:{{ $c * 100 / $total }}%"></i></div></div>
   @endforeach
  </div>
  @else<p class="empty">No orders yet.</p>@endif
 </div>
</div>

<div class="card" style="margin-bottom:16px">
 <div class="card-h"><h2>Sales by package</h2><a class="small" href="{{ route('admin.packages.index') }}">Manage packages →</a></div>
 <div class="scroll"><table class="stack">
  <thead><tr><th>Package</th><th class="num">Price</th><th class="num">Orders</th><th class="num">Approved</th><th class="num">Revenue</th><th style="width:22%">Share of orders</th><th>Preset files</th></tr></thead>
  <tbody>
  @foreach($packages as $p)
   <tr>
    <td data-l="Package"><div><b>{{ $p['name'] }}</b>@unless($p['active'])<div class="muted small">Hidden on website</div>@endunless</div></td>
    <td data-l="Price" class="num"><div>৳{{ number_format($p['price']) }}</div></td>
    <td data-l="Orders" class="num"><div>{{ $p['orders'] }}</div></td>
    <td data-l="Approved" class="num"><div>{{ $p['approved'] }}</div></td>
    <td data-l="Revenue" class="num"><div>৳{{ number_format($p['revenue']) }}</div></td>
    <td data-l="Share"><div><div class="bar" style="margin-top:8px"><i style="width:{{ $p['orders'] * 100 / $totalPkgOrders }}%"></i></div></div></td>
    <td data-l="Files"><div>@if($p['files']){{ $p['files'] }} {{ \Illuminate\Support\Str::plural('file', $p['files']) }} @else<span class="badge b-rejected">Not uploaded</span>@endif</div></td>
   </tr>
  @endforeach
  </tbody>
 </table></div>
</div>

<div class="grid two" style="align-items:start">
 <div class="card">
  <div class="card-h"><h2>Recent orders</h2><a class="small" href="{{ route('admin.orders.index') }}">View all →</a></div>
  @include('admin.orders._table', ['orders' => $recent, 'compact' => true])
 </div>
 <div class="card">
  <div class="card-h"><h2>Waiting for approval</h2><span class="muted small">Oldest first</span></div>
  @forelse($pendingList as $o)
   <a href="{{ route('admin.orders.show', $o) }}" style="display:flex;justify-content:space-between;gap:10px;padding:10px 0;border-bottom:1px solid var(--line);text-decoration:none;color:inherit">
    <span><b style="color:var(--gold2)">{{ $o->code }}</b><br><span class="muted small">{{ $o->name }} · {{ $o->method }} · {{ $o->trx_id }}</span></span>
    <span class="num"><b>৳{{ number_format($o->amount) }}</b><br><span class="muted small">{{ $o->created_at->diffForHumans() }}</span></span>
   </a>
  @empty
   <p class="empty">Nothing to approve. New orders will show up here.</p>
  @endforelse
 </div>
</div>

<div class="card" style="margin-top:16px">
 <div class="card-h"><h2>Event enquiries @if($newEnquiries)<span class="badge e-new" style="margin-left:6px;vertical-align:middle">{{ $newEnquiries }} new</span>@endif</h2><a class="small" href="{{ route('admin.enquiries.index') }}">View all →</a></div>
 @include('admin.enquiries._table', ['enquiries' => $enquiries, 'compact' => true])
</div>
@endsection

@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<div class="grid stats" style="margin-bottom:20px">
 <a class="card stat" href="{{ route('admin.orders.index', ['status' => 'pending']) }}" style="text-decoration:none;color:inherit;border-color:{{ $pending ? 'var(--warn)' : 'var(--line)' }}"><b>{{ $pending }}</b><span>Pending — approve korte hobe</span></a>
 <div class="card stat"><b>{{ $today }}</b><span>Ajker order</span></div>
 <div class="card stat"><b>৳{{ number_format($month) }}</b><span>Ei mash er approved revenue</span></div>
 <div class="card stat"><b>৳{{ number_format($revenue) }}</b><span>Mot approved revenue</span></div>
 <div class="card stat"><b>{{ $approved }}</b><span>Approved</span></div>
 <div class="card stat"><b>{{ $rejected }}</b><span>Rejected</span></div>
</div>
<div class="card">
 <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><h2 style="margin:0">Recent orders</h2><a href="{{ route('admin.orders.index') }}">Sob order →</a></div>
 @include('admin.orders._table', ['orders' => $recent])
</div>
@endsection

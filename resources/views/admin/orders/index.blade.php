@extends('admin.layout')
@section('title', 'Orders')
@section('content')
<h1>Orders</h1>
<div class="tabs">
 <a href="{{ route('admin.orders.index', request()->except('status', 'page')) }}" class="{{ !$status ? 'on' : '' }}">All ({{ $counts->sum() }})</a>
 @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $k => $v)
  <a href="{{ route('admin.orders.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $v }} ({{ $counts[$k] ?? 0 }})</a>
 @endforeach
</div>
<form class="toolbar" method="get">
 @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
 <input type="search" name="q" value="{{ request('q') }}" placeholder="Order ID, nam, phone, email, TrxID…">
 <select name="package"><option value="">Sob package</option>@foreach($packages as $p)<option value="{{ $p->slug }}" @selected(request('package') === $p->slug)>{{ $p->name_en }}</option>@endforeach</select>
 <button class="btn" type="submit">Search</button>
</form>
<div class="card">
 @include('admin.orders._table')
 @if($orders->hasPages())
 <div class="pager">
  @if($orders->previousPageUrl())<a class="btn ghost sm" href="{{ $orders->previousPageUrl() }}">← Ager</a>@endif
  <span class="muted small" style="align-self:center">Page {{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>
  @if($orders->nextPageUrl())<a class="btn ghost sm" href="{{ $orders->nextPageUrl() }}">Porer →</a>@endif
 </div>
 @endif
</div>
@endsection

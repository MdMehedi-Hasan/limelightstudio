@extends('admin.layout')
@section('title', 'Enquiries')
@section('content')
<div class="head">
 <div><h1>Event enquiries</h1><p>"Book a date" requests from the website. Each one is also emailed to you.</p></div>
</div>
<div class="grid stats" style="margin-bottom:16px">
 <div class="card stat {{ ($counts['new'] ?? 0) ? 'alert' : '' }}"><span>New</span><b>{{ $counts['new'] ?? 0 }}</b><em>{{ ($counts['new'] ?? 0) ? 'Not contacted yet' : 'All followed up' }}</em></div>
 <div class="card stat"><span>Contacted</span><b>{{ $counts['contacted'] ?? 0 }}</b><em>In conversation</em></div>
 <div class="card stat"><span>Booked</span><b>{{ $counts['booked'] ?? 0 }}</b><em>{{ $upcoming }} upcoming {{ \Illuminate\Support\Str::plural('event', $upcoming) }}</em></div>
 <div class="card stat"><span>Last 7 days</span><b>{{ $thisWeek }}</b><em>New enquiries received</em></div>
</div>
<div class="tabs">
 <a href="{{ route('admin.enquiries.index', request()->except('status', 'page')) }}" class="{{ !$status ? 'on' : '' }}">All ({{ $counts->sum() }})</a>
 @foreach(\App\Models\Enquiry::STATUSES as $k => $v)
  <a href="{{ route('admin.enquiries.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $v }} ({{ $counts[$k] ?? 0 }})</a>
 @endforeach
</div>
<form class="toolbar" method="get">
 @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
 <input type="search" name="q" value="{{ request('q') }}" placeholder="Search ID, name, phone, email, package or message…">
 <button class="btn" type="submit">Search</button>
 @if(request('q'))<a class="btn ghost" href="{{ route('admin.enquiries.index', $status ? ['status' => $status] : []) }}">Clear</a>@endif
</form>
<div class="card">
 @include('admin.enquiries._table')
 @if($enquiries->hasPages())
 <div class="pager">
  @if($enquiries->previousPageUrl())<a class="btn ghost sm" href="{{ $enquiries->previousPageUrl() }}">← Previous</a>@endif
  <span class="muted small" style="align-self:center">Page {{ $enquiries->currentPage() }} of {{ $enquiries->lastPage() }}</span>
  @if($enquiries->nextPageUrl())<a class="btn ghost sm" href="{{ $enquiries->nextPageUrl() }}">Next →</a>@endif
 </div>
 @endif
</div>
@endsection

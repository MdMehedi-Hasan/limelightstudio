@extends('admin.layout')
@section('title', $e->code)
@section('content')
<p style="margin:0 0 10px"><a href="{{ route('admin.enquiries.index') }}">← Back to enquiries</a></p>
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:18px">
 <h1 style="margin:0">{{ $e->code }}</h1><span class="badge e-{{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] }}</span>
</div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));align-items:start">
 <div class="grid">
  <div class="card">
   <h2>Customer</h2>
   <dl class="kv">
    <dt>Name</dt><dd>{{ $e->name }}</dd>
    <dt>Phone</dt><dd><a href="tel:{{ $e->phone }}">{{ $e->phone }}</a></dd>
    <dt>Email</dt><dd>@if($e->email)<a href="mailto:{{ $e->email }}">{{ $e->email }}</a>@else<span class="muted">Not given</span>@endif</dd>
    <dt>Received</dt><dd>{{ $e->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }} <span class="muted small">({{ $e->created_at->diffForHumans() }})</span></dd>
   </dl>
   <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px">
    <a class="btn" href="{{ $e->whatsapp() }}" target="_blank" rel="noopener">WhatsApp</a>
    <a class="btn ghost" href="tel:{{ $e->phone }}">Call</a>
    @if($e->email)<a class="btn ghost" href="mailto:{{ $e->email }}?subject={{ rawurlencode('Limelight Studio — your booking enquiry '.$e->code) }}">Email</a>@endif
   </div>
  </div>
  <div class="card">
   <h2>Event</h2>
   <dl class="kv">
    <dt>Event date</dt><dd>@if($e->event_date){{ $e->event_date->format('l, d F Y') }}@else<span class="muted">Not fixed yet</span>@endif</dd>
    <dt>Package</dt><dd>{{ $e->package ?: '—' }}</dd>
    <dt>Message</dt><dd style="white-space:pre-line;font-weight:400">{{ $e->message ?: '—' }}</dd>
   </dl>
  </div>
 </div>
 <form method="post" action="{{ route('admin.enquiries.update', $e) }}" class="card grid">
  @csrf @method('PUT')
  <h2 style="margin:0">Follow-up</h2>
  <div>
   <div class="muted small" style="margin-bottom:8px">Status</div>
   <div class="seg">
    @foreach(\App\Models\Enquiry::STATUSES as $k => $v)
     <label><input type="radio" name="status" value="{{ $k }}" @checked(old('status', $e->status) === $k)><span>{{ $v }}</span></label>
    @endforeach
   </div>
  </div>
  <label>Private note (only you see this)<textarea name="admin_note" rows="5" placeholder="e.g. Called on 27 Dec, wants Core 2 for holud + wedding, will confirm by Friday">{{ old('admin_note', $e->admin_note) }}</textarea></label>
  @if($e->contacted_at)<p class="muted small" style="margin:0">First followed up {{ $e->contacted_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</p>@endif
  <button class="btn" type="submit">Save</button>
 </form>
</div>
@endsection

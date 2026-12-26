@extends('admin.layout')
@section('title', 'Packages')
@section('content')
<div class="head"><div><h1>Packages</h1><p>Prices, text and preset files for the three packages on the presets page.</p></div></div>
<div class="card scroll">
<table class="stack">
 <thead><tr><th>Package</th><th>Price</th><th>Preset files</th><th>Orders</th><th>Status</th><th></th></tr></thead>
 <tbody>
 @foreach($packages as $p)
  @php($n = count($p->presetFiles()))
  <tr>
   <td data-l="Package"><div><b>{{ $p->name_bn }}</b><div class="muted small">{{ $p->name_en }} · {{ $p->slug }}</div></div></td>
   <td data-l="Price"><div>৳{{ number_format($p->price) }}@if($p->old_price) <s class="muted small">৳{{ $p->old_price }}</s>@endif</div></td>
   <td data-l="Files"><div>@if($n){{ $n }} files @else <span class="badge b-rejected">Not uploaded</span>@endif</div></td>
   <td data-l="Orders"><div>{{ $p->orders_count }}</div></td>
   <td data-l="Status"><div>@if($p->is_active)<span class="badge b-approved">Live</span>@else<span class="badge b-pending">Hidden</span>@endif</div></td>
   <td data-l=""><div><a class="btn ghost sm" href="{{ route('admin.packages.edit', $p) }}">Edit</a></div></td>
  </tr>
 @endforeach
 </tbody>
</table>
</div>
@endsection

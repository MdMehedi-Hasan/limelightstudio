@extends('admin.layout')
@section('title', 'Packages')
@section('content')
<h1>Packages</h1>
<div class="card scroll">
<table class="stack">
 <thead><tr><th>Package</th><th>Dam</th><th>Preset file</th><th>Order</th><th>Status</th><th></th></tr></thead>
 <tbody>
 @foreach($packages as $p)
  @php($n = count($p->presetFiles()))
  <tr>
   <td data-l="Package"><div><b>{{ $p->name_bn }}</b><div class="muted small">{{ $p->name_en }} · {{ $p->slug }}</div></div></td>
   <td data-l="Dam"><div>৳{{ number_format($p->price) }}@if($p->old_price) <s class="muted small">৳{{ $p->old_price }}</s>@endif</div></td>
   <td data-l="Preset file"><div>@if($n){{ $n }} ta @else <span class="badge b-rejected">Upload kora hoy ni</span>@endif</div></td>
   <td data-l="Order"><div>{{ $p->orders_count }}</div></td>
   <td data-l="Status"><div>@if($p->is_active)<span class="badge b-approved">Website e ache</span>@else<span class="badge b-pending">Lukano</span>@endif</div></td>
   <td data-l=""><div><a class="btn ghost sm" href="{{ route('admin.packages.edit', $p) }}">Edit</a></div></td>
  </tr>
 @endforeach
 </tbody>
</table>
</div>
@endsection

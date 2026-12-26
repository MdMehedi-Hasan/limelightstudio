@php($compact = $compact ?? false)
@if($enquiries->isEmpty())
 <p class="empty">No enquiries yet. When someone uses "Book a date" on the website, it shows up here.</p>
@else
<div class="scroll"><table class="stack">
 <thead><tr><th>Enquiry</th><th>Customer</th><th>Event date</th>@unless($compact)<th>Package</th>@endunless<th>Status</th>@unless($compact)<th></th>@endunless</tr></thead>
 <tbody>
 @foreach($enquiries as $e)
  <tr>
   <td data-l="Enquiry"><div><a href="{{ route('admin.enquiries.show', $e) }}"><b>{{ $e->code }}</b></a></div><div class="muted small">{{ $e->created_at->timezone('Asia/Dhaka')->format('d M, h:i A') }}</div></td>
   <td data-l="Customer"><div>{{ $e->name }}</div><div class="muted small">{{ $e->phone }}</div></td>
   <td data-l="Event date"><div>@if($e->event_date){{ $e->event_date->format('d M Y') }}<div class="muted small">{{ $e->event_date->isPast() && !$e->event_date->isToday() ? 'Passed' : ($e->event_date->isToday() ? 'Today' : 'in '.(int) now('Asia/Dhaka')->startOfDay()->diffInDays($e->event_date).' days') }}</div>@else<span class="muted">Not fixed</span>@endif</div></td>
   @unless($compact)<td data-l="Package"><div>{{ $e->package ?: '—' }}</div></td>@endunless
   <td data-l="Status"><div><span class="badge e-{{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></div></td>
   @unless($compact)<td data-l=""><div style="display:flex;gap:6px;flex-wrap:wrap"><a class="btn ghost sm" href="{{ route('admin.enquiries.show', $e) }}">Open</a><a class="btn ghost sm" href="{{ $e->whatsapp() }}" target="_blank" rel="noopener">WhatsApp</a></div></td>@endunless
  </tr>
 @endforeach
 </tbody>
</table></div>
@endif

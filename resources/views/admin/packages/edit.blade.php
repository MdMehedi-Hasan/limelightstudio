@extends('admin.layout')
@section('title', $package->name_en)
@section('content')
<p style="margin:0 0 10px"><a href="{{ route('admin.packages.index') }}">← Packages</a></p>
<h1>{{ $package->name_bn }}</h1>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,440px),1fr));align-items:start">
 <form method="post" action="{{ route('admin.packages.update', $package) }}" class="card form">
  @csrf @method('PUT')
  <h2 class="full" style="margin:0">Website e ja dekhabe</h2>
  <label class="full">Nam (Bangla, website e)<input name="name_bn" value="{{ old('name_bn', $package->name_bn) }}" required></label>
  <label class="full">Nam (English, email/report e)<input name="name_en" value="{{ old('name_en', $package->name_en) }}" required></label>
  <label class="full">Choto description<input name="subtitle_bn" value="{{ old('subtitle_bn', $package->subtitle_bn) }}"></label>
  <label>Dam (৳)<input type="number" name="price" min="1" value="{{ old('price', $package->price) }}" required></label>
  <label>Ager dam (kete dekhabe, optional)<input type="number" name="old_price" min="1" value="{{ old('old_price', $package->old_price) }}"></label>
  <label class="full">Feature (prottek line e ekta)<textarea name="features" rows="4">{{ old('features', implode("\n", $package->features ?? [])) }}</textarea></label>
  <label>Lightroom group er nam<input name="group_label" value="{{ old('group_label', $package->group_label) }}" required></label>
  <label>Order (choto age dekhabe)<input type="number" name="sort" min="0" value="{{ old('sort', $package->sort) }}"></label>
  <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured))> "সেরা মূল্য" tag</label>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active))> Website e dekhabe</label>
  <div class="full"><button class="btn" type="submit">Save</button></div>
 </form>
 <div class="card grid">
  <h2 style="margin:0">Preset file ({{ count($files) }} ta)</h2>
  <p class="muted small" style="margin:0">Package er sob preset ekta <b>ZIP</b> kore upload korun. Notun ZIP dile purono file gula bodle jabe. Folder thakle (jemon "SK Signature") Lightroom e oi nam e group hobe, ar customer er nam o thakbe.</p>
  <form method="post" action="{{ route('admin.packages.files', $package) }}" enctype="multipart/form-data" class="grid" data-confirm="Purono preset file gula bodle notun ZIP er file boshbe. Thik ache?">
   @csrf
   <input type="file" name="zip" accept=".zip,application/zip" required>
   <button class="btn" type="submit">ZIP upload</button>
  </form>
  @if($files)
   <div style="max-height:320px;overflow:auto;border:1px solid var(--line);border-radius:6px;padding:8px 12px" class="small">
    @foreach($files as $f)<div>{{ $f }}</div>@endforeach
   </div>
  @else
   <div class="flash error" style="margin:0">Ekhono kono preset upload kora hoy ni — ei package approve korle customer shudhu link pabe, ZIP pabe na.</div>
  @endif
 </div>
</div>
@endsection

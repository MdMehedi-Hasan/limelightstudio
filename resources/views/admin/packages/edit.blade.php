@extends('admin.layout')
@section('title', $package->name_en)
@section('content')
<p style="margin:0 0 10px"><a href="{{ route('admin.packages.index') }}">← Back to packages</a></p>
<div class="head"><div><h1>{{ $package->name_en }}</h1><p>{{ $package->name_bn }} · {{ $package->slug }}</p></div></div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,440px),1fr));align-items:start">
 <form method="post" action="{{ route('admin.packages.update', $package) }}" class="card form">
  @csrf @method('PUT')
  <h2 class="full" style="margin:0">Shown on the website</h2>
  <label class="full">Name (Bangla, shown on the website)<input name="name_bn" value="{{ old('name_bn', $package->name_bn) }}" required></label>
  <label class="full">Name (English, used in emails and reports)<input name="name_en" value="{{ old('name_en', $package->name_en) }}" required></label>
  <label class="full">Short description (Bangla)<input name="subtitle_bn" value="{{ old('subtitle_bn', $package->subtitle_bn) }}"></label>
  <label>Price (৳)<input type="number" name="price" min="1" value="{{ old('price', $package->price) }}" required></label>
  <label>Old price (shown crossed out, optional)<input type="number" name="old_price" min="1" value="{{ old('old_price', $package->old_price) }}"></label>
  <label class="full">Features (one per line, Bangla)<textarea name="features" rows="4">{{ old('features', implode("\n", $package->features ?? [])) }}</textarea></label>
  <label>Lightroom group name<input name="group_label" value="{{ old('group_label', $package->group_label) }}" required></label>
  <label>Sort order (lower shows first)<input type="number" name="sort" min="0" value="{{ old('sort', $package->sort) }}"></label>
  <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured))> Show "সেরা মূল্য" (best value) tag</label>
  <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active))> Show on website</label>
  <div class="full"><button class="btn" type="submit">Save</button></div>
 </form>
 <div class="card grid">
  <h2 style="margin:0">Preset files ({{ count($files) }})</h2>
  <p class="muted small" style="margin:0">Upload all presets of this package as one <b>ZIP</b>. A new ZIP replaces the current files. Folders (e.g. "SK Signature") become Lightroom preset groups, with the buyer's name added.</p>
  <form method="post" action="{{ route('admin.packages.files', $package) }}" enctype="multipart/form-data" class="grid" data-confirm="All current preset files of this package will be replaced by the files in this ZIP. Orders approved after this get the new files." data-confirm-title="Replace preset files?" data-confirm-ok="Upload & replace" data-confirm-tone="bad">
   @csrf
   <input type="file" name="zip" accept=".zip,application/zip" required>
   <button class="btn" type="submit">Upload ZIP</button>
  </form>
  @if($files)
   <div style="max-height:320px;overflow:auto;border:1px solid var(--line);border-radius:6px;padding:8px 12px" class="small">
    @foreach($files as $f)<div>{{ $f }}</div>@endforeach
   </div>
  @else
   <div class="flash error" style="margin:0">No presets uploaded yet. Approving an order for this package would send an empty download.</div>
  @endif
 </div>
</div>
@endsection

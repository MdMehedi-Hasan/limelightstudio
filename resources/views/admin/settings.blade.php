@extends('admin.layout')
@section('title', 'Settings')
@section('content')
<h1>Settings</h1>
<form method="post" action="{{ route('admin.settings.update') }}" class="card form" style="max-width:760px">
 @csrf @method('PUT')
 <h2 class="full" style="margin:0">Notification</h2>
 <label class="full">Notun order ar booking er email ei address e jabe<input type="email" name="admin_email" value="{{ old('admin_email', $s['admin_email']) }}" required></label>
 <h2 class="full" style="margin:10px 0 0">Payment (presets page e dekhay)</h2>
 <label>bKash (Personal)<input name="bkash_number" value="{{ old('bkash_number', $s['bkash_number']) }}" required></label>
 <label>Nagad (Personal)<input name="nagad_number" value="{{ old('nagad_number', $s['nagad_number']) }}" required></label>
 <label>Bank account number<input name="bank_account" value="{{ old('bank_account', $s['bank_account']) }}" required></label>
 <label>Account name<input name="bank_account_name" value="{{ old('bank_account_name', $s['bank_account_name']) }}" required></label>
 <label>Bank<input name="bank_name" value="{{ old('bank_name', $s['bank_name']) }}" required></label>
 <label>Branch<input name="bank_branch" value="{{ old('bank_branch', $s['bank_branch']) }}" required></label>
 <h2 class="full" style="margin:10px 0 0">Download</h2>
 <label>Download link koto din kaj korbe<input type="number" name="download_days" min="1" max="60" value="{{ old('download_days', $s['download_days']) }}" required></label>
 <div class="full"><button class="btn" type="submit">Save</button></div>
</form>
@endsection

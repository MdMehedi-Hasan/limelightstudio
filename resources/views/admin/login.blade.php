@extends('admin.layout')
@section('title', 'Login')
@section('content')
<div style="max-width:380px;margin:8vh auto 0">
 <div style="text-align:center;margin-bottom:22px"><img src="/images/logo.png" alt="Limelight Studio" style="height:96px"></div>
 <form method="post" action="{{ route('admin.login') }}" class="card grid">
  @csrf
  <h1 style="margin:0;text-align:center">Admin login</h1>
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
  <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
  <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
  <button class="btn" type="submit">Login</button>
 </form>
</div>
@endsection

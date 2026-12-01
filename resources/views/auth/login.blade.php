@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="auth">
  <div class="brand">🐖 BWA Farm</div>
  <p class="sub" style="text-align:center;margin-bottom:16px">Babuyang Walang Amoy farm manager</p>
  <div class="card">
    <h2>Log in</h2>
    @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('login') }}" class="form" style="grid-template-columns:1fr">
      @csrf
      <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
      <div><label>Password</label><input type="password" name="password" required></div>
      <label class="chk"><input type="checkbox" name="remember" value="1"> Remember me</label>
      <button class="btn" type="submit">Log in</button>
    </form>
    <p class="muted" style="margin:14px 0 0">No account? <a href="{{ route('register') }}">Register as a farmer</a></p>
  </div>
</div>
@endsection

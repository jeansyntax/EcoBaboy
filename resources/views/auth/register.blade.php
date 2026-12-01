@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="auth" style="max-width:520px">
  <div class="brand">🐖 BWA Farm</div>
  <div class="card">
    <h2>Create a farmer account</h2>
    @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('register') }}" class="form">
      @csrf
      <div><label>Full name</label><input name="name" value="{{ old('name') }}" required></div>
      <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
      <div><label>Farm name</label><input name="farm_name" value="{{ old('farm_name') }}"></div>
      <div><label>Barangay</label><input name="barangay" value="{{ old('barangay') }}" required></div>
      <div class="full"><label>Phone (optional)</label><input name="phone" value="{{ old('phone') }}"></div>
      <div><label>Password</label><input type="password" name="password" required></div>
      <div><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
      <div class="full"><button class="btn" type="submit">Register</button></div>
    </form>
    <p class="muted" style="margin:14px 0 0">Already registered? <a href="{{ route('login') }}">Log in</a></p>
  </div>
</div>
@endsection

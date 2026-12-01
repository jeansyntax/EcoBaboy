@extends('layouts.public')
@section('title', 'Register')
@section('content')
<div class="authwrap">
  <aside class="authside">
    <a href="{{ route('welcome') }}" class="brand">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo" style="filter:brightness(0) invert(1)">
      <span class="wm">ECO BABOY<small>Farm manager</small></span>
    </a>
    <div>
      <h2>Set up your farm in a few minutes.</h2>
      <p>Create your farmer account, add your first pen and start tracking pigs, bedding and health.</p>
      <ul class="ticks">
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>Plan pen space before you build</li>
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>Keep batch and bedding records tidy</li>
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>Report health concerns to your barangay</li>
      </ul>
    </div>
    <small class="copy">&copy; {{ date('Y') }} ECO BABOY</small>
  </aside>

  <main class="authmain">
    <div class="authbox wide">
      <a href="{{ route('welcome') }}" class="brand mbrand">
        <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo">
        <span class="wm">ECO BABOY<small>Farm manager</small></span>
      </a>
      <h1>Create a farmer account</h1>
      <p class="sub">Tell us a little about you and your farm.</p>

      @if($errors->any())<div class="flash err"><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif

      <form method="POST" action="{{ route('register') }}" class="form">
        @csrf
        <div><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
        <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
        <div><label for="farm_name">Farm name</label><input id="farm_name" name="farm_name" value="{{ old('farm_name') }}"></div>
        <div><label for="barangay">Barangay</label><input id="barangay" name="barangay" value="{{ old('barangay') }}" required></div>
        <div class="full"><label for="phone">Phone (optional)</label><input id="phone" name="phone" value="{{ old('phone') }}"></div>
        <div><label for="password">Password</label><input id="password" type="password" name="password" required></div>
        <div><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" required></div>
        <div class="full"><button class="btn block lg" type="submit">Create account</button></div>
      </form>
      <p class="foot">Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </div>
  </main>
</div>
@endsection

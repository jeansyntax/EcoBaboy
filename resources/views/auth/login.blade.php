@extends('layouts.public')
@section('title', 'Log in')
@section('content')
<div class="authwrap">
  <aside class="authside">
    <a href="{{ route('welcome') }}" class="brand">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo" style="filter:brightness(0) invert(1)">
      <span class="wm">ECO BABOY<small>Farm manager</small></span>
    </a>
    <div>
      <h2>Welcome back to cleaner, smarter hog farming.</h2>
      <p>Pick up where you left off: check your pens, health reports and the ASF map in one place.</p>
      <ul class="ticks">
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>Pen space checked against pig needs</li>
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>See ASF cases around you on the map</li>
        <li><span class="ck">@include('partials.icon', ['n' => 'check'])</span>Early health reporting with simple triage</li>
      </ul>
    </div>
    <small class="copy">&copy; {{ date('Y') }} ECO BABOY</small>
  </aside>

  <main class="authmain">
    <div class="authbox">
      <a href="{{ route('welcome') }}" class="brand mbrand">
        <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo">
        <span class="wm">ECO BABOY<small>Farm manager</small></span>
      </a>
      <h1>Log in</h1>
      <p class="sub">Enter your details to access your farm dashboard.</p>

      @if($errors->any())<div class="flash err"><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif

      <form method="POST" action="{{ route('login') }}" class="form" style="grid-template-columns:1fr">
        @csrf
        <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus></div>
        <div><label for="password">Password</label><input id="password" type="password" name="password" placeholder="Enter your password" required></div>
        <label class="chk"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn block lg" type="submit">Log in</button>
      </form>
      <p class="foot">No account yet? <a href="{{ route('register') }}">Register as a farmer</a></p>
    </div>
  </main>
</div>
@endsection

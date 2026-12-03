@extends('layouts.public')
@section('title', 'Welcome')
@section('content')

<header class="pubnav">
  <div class="in">
    <a href="{{ route('welcome') }}" class="brand">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo">
      <span class="wm">ECO BABOY<small>Farm manager</small></span>
    </a>
    <nav class="links">
      <a href="#features">Features</a>
      <a href="#how">How it works</a>
    </nav>
    <div class="sp"></div>
    <div class="ctas">
      @auth
        <a class="btn" href="{{ route('dashboard') }}">Go to dashboard @include('partials.icon', ['n' => 'arrow'])</a>
      @else
        <a class="btn ghost" href="{{ route('login') }}">Log in</a>
        <a class="btn" href="{{ route('register') }}">Get started</a>
      @endauth
    </div>
  </div>
</header>

<section class="hero">
  <div class="wrap">
    <div>
      <span class="eyebrow">@include('partials.icon', ['n' => 'leaf'])Smart hog farm manager</span>
      <h1>Cleaner, smarter <em>hog farming</em>, all in one place.</h1>
      <p class="lead">ECO BABOY helps raisers plan pen space, track your pigs, report health problems early and see African swine fever cases on a map, so your farm stays productive and protected.</p>
      <div class="ctas">
        @auth
          <a class="btn lg" href="{{ route('dashboard') }}">Open your dashboard @include('partials.icon', ['n' => 'arrow'])</a>
        @else
          <a class="btn lg" href="{{ route('register') }}">Create an account @include('partials.icon', ['n' => 'arrow'])</a>
          <a class="btn lg ghost" href="{{ route('login') }}">Log in</a>
        @endauth
      </div>
      <div class="trust">
        <span>@include('partials.icon', ['n' => 'check'])Built for local raisers</span>
        <span>@include('partials.icon', ['n' => 'check'])Works with LGU reporting</span>
        <span>@include('partials.icon', ['n' => 'check'])Works on phone and desktop</span>
      </div>
    </div>

    <div class="hero-art" aria-hidden="true">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="">
      <div class="fchip c1"><span class="ic">@include('partials.icon', ['n' => 'pens'])</span><div>Pen space<small>Comfortable</small></div></div>
      <div class="fchip c2"><span class="ic">@include('partials.icon', ['n' => 'map'])</span><div>ASF map<small>Stay alert</small></div></div>
      <div class="fchip c3"><span class="ic">@include('partials.icon', ['n' => 'health'])</span><div>Health watch<small>Report early</small></div></div>
    </div>
  </div>
</section>

<section class="section alt" id="features">
  <div class="wrap">
    <div class="sechead">
      <span class="eyebrow">Features</span>
      <h2>Everything you need to run a healthy, eco-friendly farm</h2>
      <p>Simple tools that fit daily farm work, from the pen to the barangay.</p>
    </div>
    <div class="features">
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'ruler'])</div><h3>Pen space planning</h3><p>Every pen is checked against the space its pigs need, so you know when it is comfortable, tight or overcrowded.</p></div>
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div><h3>Pig batch tracking</h3><p>Record each batch with its stage, head count and average weight, and keep track of what is active, sold or lost.</p></div>
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'map'])</div><h3>ASF map</h3><p>Report suspected African swine fever with a pin, and see confirmed cases, quarantine circles and risky barangays on a live map.</p></div>
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'health'])</div><h3>Health reports</h3><p>Report symptoms in seconds and get a simple triage level, so urgent cases are flagged right away.</p></div>
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'cube'])</div><h3>3D pen simulator</h3><p>Try any pen size before you build. Add pigs and see how they would fit and move in the space.</p></div>
      <div class="feature"><div class="ic">@include('partials.icon', ['n' => 'shield'])</div><h3>LGU oversight</h3><p>Administrators see open reports by barangay and can tune the space standards used across the system.</p></div>
    </div>
  </div>
</section>

<section class="section" id="how">
  <div class="wrap">
    <div class="sechead">
      <span class="eyebrow">How it works</span>
      <h2>Up and running in three steps</h2>
      <p>No complicated setup. Start with a pen and build from there.</p>
    </div>
    <div class="steps">
      <div class="step"><h3>Set up your pens</h3><p>Add each pen with its size and the stage of pigs it houses. ECO BABOY works out how many pigs fit.</p></div>
      <div class="step"><h3>Log your pigs</h3><p>Record batches and health reports as you go. It takes a minute and keeps your records tidy.</p></div>
      <div class="step"><h3>Act on alerts</h3><p>Your dashboard highlights crowded pens, open health reports and ASF cases near you so nothing slips by.</p></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="wrap">
    <div>
      <h2>Start managing your farm the eco-friendly way.</h2>
      <p>Keep your pens clean, your pigs healthy and your records in order, from any device.</p>
    </div>
    <div class="ctas">
      @auth
        <a class="btn lg light" href="{{ route('dashboard') }}">Go to dashboard</a>
      @else
        <a class="btn lg light" href="{{ route('register') }}">Get started</a>
        <a class="btn lg outline-light" href="{{ route('login') }}">Log in</a>
      @endauth
    </div>
  </div>
</section>

<footer class="pubfoot">
  <div class="wrap">
    <a href="{{ route('welcome') }}" class="brand">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo">
      <span class="wm">ECO BABOY</span>
    </a>
    <div class="fl">
      <span>&copy; {{ date('Y') }} ECO BABOY. All rights reserved.</span>
      @guest<a href="{{ route('login') }}">Log in</a>@endguest
    </div>
  </div>
</footer>
@endsection

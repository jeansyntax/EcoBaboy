<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') | ECO BABOY</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
<meta name="theme-color" content="#4d6b3c">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
@stack('head')
</head>
<body>
@php($u = auth()->user())
@php($unread = $u->farmAlerts()->whereNull('read_at')->count())
<div class="shell">
  <aside class="side noprint" id="side">
    <a href="{{ route('dashboard') }}" class="brand">
      <img src="{{ asset('images/ecobaboy-logo.png') }}" alt="ECO BABOY logo">
      <span class="wm">ECO BABOY<small>Farm manager</small></span>
    </a>

    <nav class="nav">
      <div class="sec">Overview</div>
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">@include('partials.icon', ['n' => 'dashboard'])Dashboard</a>

      <div class="sec">Farm</div>
      <a href="{{ route('pens.index') }}" class="{{ request()->routeIs('pens.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'pens'])Pens</a>
      <a href="{{ route('pigs.index') }}" class="{{ request()->routeIs('pigs.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'pigs'])Pig batches</a>
      <a href="{{ route('health.index') }}" class="{{ request()->routeIs('health.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'health'])Health reports</a>
      <a href="{{ route('asf.map') }}" class="{{ request()->routeIs('asf.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'map'])ASF map</a>
      <a href="{{ route('movements.index') }}" class="{{ request()->routeIs('movements.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'truck'])Movements</a>
      <a href="{{ route('schedule') }}" class="{{ request()->routeIs('schedule*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'calendar'])Schedule</a>
      <a href="{{ route('biosecurity') }}" class="{{ request()->routeIs('biosecurity') ? 'on' : '' }}">@include('partials.icon', ['n' => 'shield'])Biosecurity</a>
      <a href="{{ route('simulator') }}" class="{{ request()->routeIs('simulator') ? 'on' : '' }}">@include('partials.icon', ['n' => 'cube'])3D simulator</a>

      @if($u->isAdmin())
        <div class="sec">Administration</div>
        <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'on' : '' }}">@include('partials.icon', ['n' => 'shield'])Overview</a>
        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'on' : '' }}">@include('partials.icon', ['n' => 'file'])All reports</a>
        <a href="{{ route('admin.asf.report') }}" class="{{ request()->routeIs('admin.asf.report') || request()->routeIs('admin.asf.case') ? 'on' : '' }}">@include('partials.icon', ['n' => 'chart'])ASF reports</a>
        <a href="{{ route('admin.biosecurity') }}" class="{{ request()->routeIs('admin.biosecurity') ? 'on' : '' }}">@include('partials.icon', ['n' => 'shield'])Farm biosecurity</a>
        <a href="{{ route('admin.standards') }}" class="{{ request()->routeIs('admin.standards') ? 'on' : '' }}">@include('partials.icon', ['n' => 'sliders'])Space standards</a>
      @endif
    </nav>

    <div class="side-foot">
      <div class="usercard">
        <div class="avatar">{{ $u->initials }}</div>
        <div><div class="nm">{{ $u->name }}</div><div class="sm">{{ $u->farm_name ?: $u->barangay }}</div></div>
      </div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="logout">@include('partials.icon', ['n' => 'logout'])Log out</button>
      </form>
    </div>
  </aside>
  <div class="scrim" id="scrim"></div>

  <div class="stage">
    <header class="topbar noprint">
      <button class="iconbtn" id="navbtn" type="button" aria-label="Open menu">@include('partials.icon', ['n' => 'menu'])</button>
      <div class="crumbs"><span class="pre">ECO BABOY <span>/</span></span> <b>@yield('title', 'Dashboard')</b></div>
      <div class="sp"></div>
      <a class="bell" href="{{ route('alerts') }}" aria-label="Alerts">@include('partials.icon', ['n' => 'bell'])@if($unread)<b>{{ $unread > 9 ? '9+' : $unread }}</b>@endif</a>
      <div class="datepill">@include('partials.icon', ['n' => 'calendar']){{ now()->format('l, M j, Y') }}</div>
      <a href="{{ route('welcome') }}" class="btn ghost sm">Welcome page</a>
    </header>

    <main class="main">
      @if(session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
      @if(session('warn'))<div class="flash warn">{{ session('warn') }}</div>@endif
      @if($errors->any())
        <div class="flash err"><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
      @endif
      @yield('content')
    </main>
  </div>
</div>
<script>
(function(){
  var b=document.body;
  function t(){b.classList.toggle('nav-open')}
  var n=document.getElementById('navbtn'),s=document.getElementById('scrim');
  if(n)n.addEventListener('click',t);
  if(s)s.addEventListener('click',t);
})();
</script>
@stack('scripts')
</body>
</html>

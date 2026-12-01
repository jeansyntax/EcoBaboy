<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'BWA Farm') | Babuyang Walang Amoy</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
<div class="shell">
  <aside class="side">
    <div class="brand">🐖 BWA Farm</div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
    <a href="{{ route('pens.index') }}" class="{{ request()->routeIs('pens.*') ? 'on' : '' }}">Pens</a>
    <a href="{{ route('pigs.index') }}" class="{{ request()->routeIs('pigs.*') ? 'on' : '' }}">Pig batches</a>
    <a href="{{ route('bedding.index') }}" class="{{ request()->routeIs('bedding.*') ? 'on' : '' }}">Bedding log</a>
    <a href="{{ route('health.index') }}" class="{{ request()->routeIs('health.*') ? 'on' : '' }}">Health reports</a>
    <a href="{{ route('simulator') }}" class="{{ request()->routeIs('simulator') ? 'on' : '' }}">3D simulator</a>
    @if(auth()->user()->isAdmin())
      <div class="sec">Admin</div>
      <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'on' : '' }}">Overview</a>
      <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'on' : '' }}">All reports</a>
      <a href="{{ route('admin.standards') }}" class="{{ request()->routeIs('admin.standards') ? 'on' : '' }}">Space standards</a>
    @endif
    <div class="who">{{ auth()->user()->name }}<br>{{ auth()->user()->farm_name ?: auth()->user()->barangay }}</div>
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
  </aside>
  <main class="main">
    @if(session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
    @if(session('warn'))<div class="flash warn">{{ session('warn') }}</div>@endif
    @if($errors->any())
      <div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
  </main>
</div>
@else
  @yield('content')
@endauth
@stack('scripts')
</body>
</html>

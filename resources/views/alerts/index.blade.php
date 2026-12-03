@extends('layouts.app')
@section('title', 'Alerts')
@section('content')
<div class="top">
  <div><h1>Alerts</h1><p class="sub">Warnings about ASF cases near your farm and tasks that need you.</p></div>
  @if($alerts->whereNull('read_at')->count())
    <form method="POST" action="{{ route('alerts.read') }}">@csrf<button class="btn ghost">Mark all as read</button></form>
  @endif
</div>
@if(! auth()->user()->isAdmin() && ! auth()->user()->hasLocation())
  <div class="alert">@include('partials.icon', ['n' => 'map'])<div><b>Set your farm location</b><br><span style="font-size:12.5px">So we can warn you when ASF is confirmed near your farm. It stays private.</span></div><a class="go" href="{{ route('farm.location') }}">Set location</a></div>
@endif
@forelse($alerts as $a)
  <div class="alert {{ $a->type === 'asf_confirmed' ? 'bad' : '' }}" style="{{ $a->read_at ? 'opacity:.7' : '' }}">
    @include('partials.icon', ['n' => 'alert'])
    <div><b>{{ $a->title }}</b>@unless($a->read_at) <span class="badge b-open" style="margin-left:6px">new</span>@endunless<br>
      <span style="font-size:13px">{{ $a->body }}</span><br><small class="muted">{{ $a->created_at->diffForHumans() }}</small></div>
    @if($a->url)<a class="go" href="{{ $a->url }}">View</a>@endif
  </div>
@empty
  <div class="card"><div class="empty"><div class="ic">@include('partials.icon', ['n' => 'check'])</div>No alerts. You will be warned here when ASF is confirmed near your farm.</div></div>
@endforelse
@endsection

@extends('layouts.app')
@section('title', $pen->name)
@section('content')
<div class="top">
  <div><h1>{{ $pen->name }} <span class="badge b-{{ $pen->fit_status }}" style="vertical-align:middle">{{ $pen->fit_status }}</span></h1>
    <p class="sub">{{ $pen->length_m + 0 }} × {{ $pen->width_m + 0 }} m, {{ ucfirst($pen->stage) }}, {{ $pen->space_per_pig + 0 }} m² per pig</p></div>
  <div>
    <a class="btn ghost" href="{{ route('bedding.create', ['pen' => $pen->id]) }}">Log bedding</a>
    <a class="btn ghost" href="{{ route('pens.edit', $pen) }}">Edit pen</a>
  </div>
</div>

@if($alert)<div class="alert">{{ $alert }}</div>@endif

<div class="card">
  <div class="bar">
    <button class="btn" id="btnAdd" type="button">+ Add pig</button>
    <button class="btn ghost" id="btnAdd5" type="button">+5</button>
    <button class="btn ghost" id="btnRem" type="button">− Remove</button>
    <button class="btn ghost" id="btnReset" type="button">Reset to actual ({{ $pen->pig_count }})</button>
    <button class="btn ghost" id="btnPause" type="button">Pause</button>
  </div>
  @include('partials.sim', ['l' => $pen->length_m + 0, 'w' => $pen->width_m + 0, 'stage' => $pen->stage, 'space' => $pen->space_per_pig + 0, 'count' => $pen->pig_count, 'standards' => $standards])
  <p class="muted" style="font-size:12px;margin:10px 0 0">Add or remove pigs to test "what if" without changing your records. Space values are starting defaults, confirm them with your vet or the BAI.</p>
</div>

<div class="grid g2">
  <div class="card">
    <h2>Pig batches in this pen</h2>
    @forelse($pen->batches->where('status', 'active') as $b)
      <div style="padding:6px 0;border-bottom:1px solid #eee9dc"><b>{{ $b->batch_name }}</b>: {{ $b->head_count }} pigs{{ $b->avg_weight_kg ? ', avg ' . ($b->avg_weight_kg + 0) . ' kg' : '' }}</div>
    @empty
      <p class="muted">No pigs assigned. <a href="{{ route('pigs.create') }}">Add a batch</a>.</p>
    @endforelse
  </div>
  <div class="card">
    <h2>Recent bedding logs</h2>
    @forelse($logs as $l)
      <div style="padding:6px 0;border-bottom:1px solid #eee9dc">{{ $l->logged_at->format('M d') }}: {{ $l->depth_cm }} cm, {{ $l->moisture }}, {{ $l->action }}</div>
    @empty
      <p class="muted">No bedding logs yet.</p>
    @endforelse
  </div>
</div>
@endsection

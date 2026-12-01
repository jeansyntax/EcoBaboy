@extends('layouts.app')
@section('title', 'New bedding log')
@section('content')
<div class="top"><div><h1>New bedding log</h1></div></div>
<div class="card">
  <form method="POST" action="{{ route('bedding.store') }}" class="form">
    @csrf
    <div><label>Pen</label>
      <select name="pen_id" required>
        @foreach($pens as $p)<option value="{{ $p->id }}" @selected((string) old('pen_id', $selected) === (string) $p->id)>{{ $p->name }}</option>@endforeach
      </select></div>
    <div><label>Date</label><input type="date" name="logged_at" value="{{ old('logged_at', now()->format('Y-m-d')) }}" required></div>
    <div><label>Bedding depth (cm)</label><input type="number" name="depth_cm" min="0" max="100" value="{{ old('depth_cm', 30) }}" required></div>
    <div><label>Moisture</label>
      <select name="moisture">@foreach(['dry', 'good', 'wet'] as $m)<option value="{{ $m }}" @selected(old('moisture', 'good') === $m)>{{ ucfirst($m) }}</option>@endforeach</select></div>
    <div><label>Bedding temperature (°C)</label><input type="number" step="0.1" name="temperature_c" value="{{ old('temperature_c') }}"></div>
    <div><label>Action taken</label>
      <select name="action">@foreach(['none' => 'None', 'turned' => 'Turned', 'added' => 'Added rice hull', 'replaced' => 'Replaced'] as $k => $v)<option value="{{ $k }}" @selected(old('action', 'none') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="full"><label>Notes</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea></div>
    <div class="full"><button class="btn" type="submit">Save log</button> <a class="btn ghost" href="{{ route('bedding.index') }}">Cancel</a></div>
  </form>
  @if($pens->isEmpty())<p class="muted">Create a pen first.</p>@endif
</div>
@endsection

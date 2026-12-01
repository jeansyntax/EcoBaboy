@extends('layouts.app')
@section('title', 'New health report')
@section('content')
<div class="top"><div><h1>Report sick pigs</h1><p class="sub">This is a triage form, not a diagnosis. Only a vet can confirm a disease.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('health.store') }}" class="form">
    @csrf
    <div><label>Pen</label>
      <select name="pen_id"><option value="">Not sure / whole farm</option>
        @foreach($pens as $p)<option value="{{ $p->id }}" @selected((string) old('pen_id') === (string) $p->id)>{{ $p->name }}</option>@endforeach
      </select></div>
    <div><label>Date</label><input type="date" name="reported_on" value="{{ old('reported_on', now()->format('Y-m-d')) }}" required></div>
    <div><label>Barangay</label><input name="barangay" value="{{ old('barangay', auth()->user()->barangay) }}" required></div>
    <div><label>Pigs affected</label><input type="number" min="1" name="pigs_affected" value="{{ old('pigs_affected', 1) }}" required></div>
    <div><label>Pigs dead</label><input type="number" min="0" name="pigs_dead" value="{{ old('pigs_dead', 0) }}" required></div>
    <div class="full"><label>Signs you see</label>
      <div class="form" style="gap:8px">
        @foreach($symptoms as $k => $label)
          <label class="chk"><input type="checkbox" name="symptoms[]" value="{{ $k }}" @checked(in_array($k, old('symptoms', [])))> {{ $label }}</label>
        @endforeach
      </div></div>
    <div class="full"><label>Notes</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea></div>
    <div class="full"><button class="btn" type="submit">Submit report</button> <a class="btn ghost" href="{{ route('health.index') }}">Cancel</a></div>
  </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'New health report')
@section('content')
@push('head')<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">@endpush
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
    <div class="full asfbox">
      <label class="chk"><input type="checkbox" id="asfCheck" name="asf_suspected" value="1" @checked(old('asf_suspected'))> <b>I suspect African swine fever (ASF)</b></label>
      <p class="sub" style="margin-top:6px;font-size:12.5px">Tick this if pigs have a high fever, red or purple skin, bleeding, or several die suddenly. It is a suspicion only: an administrator will confirm or rule it out.</p>
      <div id="asfPin" style="display:none;margin-top:14px">
        <label>Mark where your farm is <span class="muted">(tap the map, or use your location)</span></label>
        <div id="pinMap" class="pinmap" data-img="{{ asset('vendor/leaflet/images') }}/"></div>
        <input type="hidden" name="latitude" id="lat" value="{{ old('latitude') }}">
        <input type="hidden" name="longitude" id="lng" value="{{ old('longitude') }}">
        <div style="display:flex;gap:10px;align-items:center;margin-top:10px;flex-wrap:wrap">
          <button type="button" class="btn ghost sm" id="useLoc">@include('partials.icon', ['n' => 'map'])Use my location</button>
          <span class="sub" id="pinStatus">No point chosen yet.</span>
        </div>
        <p class="sub" style="font-size:12px;margin-top:8px">Privacy: only administrators see your exact pin. Other farmers see an approximate point (within about 1 km) without your farm name.</p>
      </div>
    </div>
    <div class="full"><button class="btn" type="submit">Submit report</button> <a class="btn ghost" href="{{ route('health.index') }}">Cancel</a></div>
  </form>
</div>
@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('js/asf-pin.js') }}?v={{ @filemtime(public_path('js/asf-pin.js')) }}"></script>
@endpush
@endsection

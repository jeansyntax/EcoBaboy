@extends('layouts.app')
@section('title', 'Farm location')
@section('content')
@push('head')<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">@endpush
<div class="top"><div><h1>Farm location</h1><p class="sub">Used only to warn you when ASF is confirmed close to your farm.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('farm.location.save') }}">
    @csrf
    <label>Tap the map where your farm is</label>
    <div id="pinMap" class="pinmap" data-img="{{ asset('vendor/leaflet/images') }}/"></div>
    <input type="hidden" name="latitude" id="lat" value="{{ old('latitude', $u->latitude) }}">
    <input type="hidden" name="longitude" id="lng" value="{{ old('longitude', $u->longitude) }}">
    <div style="display:flex;gap:10px;align-items:center;margin:12px 0;flex-wrap:wrap">
      <button type="button" class="btn ghost sm" id="useLoc">@include('partials.icon', ['n' => 'map'])Use my location</button>
      <span class="sub" id="pinStatus">{{ $u->hasLocation() ? 'Current location is set. Tap to change it.' : 'No point chosen yet.' }}</span>
    </div>
    <p class="sub" style="font-size:12px;margin-bottom:14px">Privacy: this location is never shown to other farmers. Only administrators can see it.</p>
    <button class="btn" type="submit">Save location</button> <a class="btn ghost" href="{{ route('dashboard') }}">Cancel</a>
  </form>
</div>
@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('js/asf-pin.js') }}?v={{ @filemtime(public_path('js/asf-pin.js')) }}"></script>
@endpush
@endsection

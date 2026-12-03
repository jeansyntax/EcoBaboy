@extends('layouts.app')
@section('title', 'ASF map')
@section('content')
@push('head')<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">@endpush

<div class="top">
  <div>
    <h1>ASF map</h1>
    <p class="sub">African swine fever reports from farms. Pins are cases, red circles are quarantine radius around confirmed cases.</p>
  </div>
  <div><a class="btn" href="{{ route('health.create') }}">@include('partials.icon', ['n' => 'plus'])Report sick pigs</a></div>
</div>

<div class="grid g4">
  <div class="card kpi bad"><div class="ic">@include('partials.icon', ['n' => 'alert'])</div><div><b id="kConfirmed">-</b><span>Confirmed cases</span></div></div>
  <div class="card kpi warn"><div class="ic">@include('partials.icon', ['n' => 'health'])</div><div><b id="kSuspected">-</b><span>Suspected cases</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'map'])</div><div><b id="kBarangays">-</b><span>Barangays affected</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'shield'])</div><div><b id="kHigh">-</b><span>High-risk barangays</span></div></div>
</div>

<div class="grid g21">
  <div class="card">
    <div class="bar">
      <div><label for="fYear">Year</label>
        <select id="fYear">@foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach</select></div>
      <div><label for="fMonth">Month</label>
        <select id="fMonth"><option value="">All months</option>
          @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $i => $m)<option value="{{ $i + 1 }}">{{ $m }}</option>@endforeach
        </select></div>
      <div><label for="fStatus">Status</label>
        <select id="fStatus">
          <option value="">Confirmed and suspected</option>
          <option value="confirmed">Confirmed only</option>
          <option value="suspected">Suspected only</option>
          <option value="ruled_out">Ruled out</option>
        </select></div>
      <label class="chk" style="height:42px"><input type="checkbox" id="fClosed"> Include resolved</label>
    </div>

    <div class="maptools">
      <div class="seg" role="group" aria-label="Base map">
        <button type="button" class="on" data-base="street">Street</button>
        <button type="button" data-base="satellite">Satellite</button>
      </div>
      <label class="chk"><input type="checkbox" id="tRings" checked> Radius circles</label>
      <label class="chk"><input type="checkbox" id="tHeat"> Heatmap</label>
      <button type="button" class="btn ghost sm" id="bReset" style="margin-left:auto">Reset view</button>
    </div>

    <div class="asfmap" id="asfMap">
      <div class="mapmsg" id="asfMsg"></div>
    </div>

    <div class="maplegend">
      <span><i class="dot" style="background:#b13a32"></i>Confirmed</span>
      <span><i class="dot" style="background:#d79b2e"></i>Suspected</span>
      <span><i class="dot" style="background:#8b968a"></i>Ruled out</span>
      <span><i class="ring" style="background:rgba(177,58,50,.18);border:1.5px solid #b13a32"></i><span id="lgRed">Quarantine radius</span></span>
      <span><i class="ring" style="border:1.5px dashed #c98a1d"></i><span id="lgWatch">Watch radius</span></span>
    </div>
    <p class="sub" style="font-size:12px;margin-top:10px">Pins with a dashed outline are approximate (within about 1 km) because they belong to another farm. Farms are shown by code only, never by name. Only administrators see exact locations.</p>
  </div>

  <div class="card">
    <div class="card-head"><div><h2>Barangays</h2><p class="sub">Ranked by cases. Click one to zoom in.</p></div></div>
    <div id="brgyList" class="rank"></div>
    <p class="sub" style="font-size:12px;margin-top:10px">Risk: moderate from <b>{{ $settings['moderate_min'] }}</b> cases, high from <b>{{ $settings['high_min'] }}</b> cases. Ruled-out cases are never counted.</p>
  </div>
</div>

@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('vendor/leaflet/leaflet-heat.js') }}"></script>
<script>window.ASF_CFG = { dataUrl: @json(route('asf.data')) };</script>
<script src="{{ asset('js/asf-map.js') }}?v={{ @filemtime(public_path('js/asf-map.js')) }}"></script>
@endpush
@endsection

@extends('layouts.app')
@section('title', 'Space standards')
@section('content')
<div class="top"><div><h1>Space standards</h1>
  <p class="sub">Space needed per pig. Starting values only, replace them with figures from the BAI or your municipal vet.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('admin.standards.save') }}" class="tw">
    @csrf
    <table>
      <tr><th>Stage</th><th>Label</th><th>Weight range</th><th>Space per pig (m²)</th></tr>
      @foreach($rows as $r)
        <tr>
          <td>{{ ucfirst($r->stage) }}</td>
          <td><input name="s[{{ $r->stage }}][label]" value="{{ $r->label }}" required></td>
          <td><input name="s[{{ $r->stage }}][weight_range]" value="{{ $r->weight_range }}"></td>
          <td><input type="number" step="0.05" min="0.1" max="10" name="s[{{ $r->stage }}][space]" value="{{ $r->space_per_pig + 0 }}" required></td>
        </tr>
      @endforeach
    </table>
    <p style="margin-top:18px"><button class="btn" type="submit">Save changes</button></p>
  </form>
</div>
<div class="top" style="margin-top:28px"><div><h1>ASF map settings</h1>
  <p class="sub">Controls the circles and risk levels on the ASF map.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('admin.asf.save') }}" class="form">
    @csrf
    <div><label for="red_km">Quarantine radius (km)</label><input id="red_km" type="number" step="0.1" min="0.1" max="50" name="red_km" value="{{ $asf['red_km'] + 0 }}" required>
      <p class="sub" style="font-size:12px;margin-top:4px">DA Administrative Circular No. 11 (2019) defines the quarantine area as up to 1 km around an infected farm.</p></div>
    <div><label for="watch_km">Watch radius (km)</label><input id="watch_km" type="number" step="0.1" min="0.1" max="100" name="watch_km" value="{{ $asf['watch_km'] + 0 }}" required>
      <p class="sub" style="font-size:12px;margin-top:4px">A wider ring for extra surveillance. Starting value only, set it to your office's guidance.</p></div>
    <div><label for="moderate_min">Moderate risk from (cases per barangay)</label><input id="moderate_min" type="number" min="1" name="moderate_min" value="{{ $asf['moderate_min'] }}" required></div>
    <div><label for="high_min">High risk from (cases per barangay)</label><input id="high_min" type="number" min="2" name="high_min" value="{{ $asf['high_min'] }}" required></div>
    <div class="full"><button class="btn" type="submit">Save ASF settings</button></div>
  </form>
</div>
@endsection

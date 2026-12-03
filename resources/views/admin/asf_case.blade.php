@extends('layouts.app')
@section('title', 'ASF case ' . $r->user->farm_code)
@section('content')
@php $badge = fn ($st) => match ($st) { 'confirmed', 'quarantined' => 'b-confirmed', 'cleared' => 'b-resolved', 'ruled_out' => 'b-ruled_out', default => 'b-suspected' }; @endphp
<div class="top">
  <div><h1>Case {{ $r->user->farm_code }}</h1><p class="sub">Reported {{ $r->reported_on->format('M d, Y') }} in {{ $r->barangay }}</p></div>
  <div><a class="btn ghost" href="{{ route('admin.reports', ['asf' => 1]) }}">Back to reports</a></div>
</div>
<div class="grid g21">
  <div>
    <div class="card" style="margin-bottom:18px">
      <div class="card-head"><div><h2>Update case</h2><p class="sub">Current: <span class="badge {{ $badge($r->asf_stage) }}">{{ $r->stageLabel() ?? 'Reported' }}</span></p></div></div>
      <form method="POST" action="{{ route('admin.asf.set', $r) }}" class="form">
        @csrf
        <div><label>Move to stage</label>
          <select name="stage">@foreach(\App\Models\HealthReport::ASF_STAGES as $k => $v)<option value="{{ $k }}" @selected($r->asf_stage === $k)>{{ $v }}</option>@endforeach</select></div>
        <div><label>Note (optional)</label><input name="note" maxlength="500" placeholder="e.g. sample sent to RADDL, quarantine tape placed"></div>
        <div class="full"><button class="btn" type="submit">Save update</button></div>
      </form>
      <p class="sub" style="font-size:12px;margin-top:10px">Choosing <b>Confirmed</b> sends an alert to farms inside the {{ $s['red_km'] + 0 }} km quarantine radius, the {{ $s['watch_km'] + 0 }} km watch radius, and the same barangay. Alerts show only the case code, never the farm name.@if($r->asf_status === 'confirmed') {{ $alerted }} farm(s) have been alerted for this case.@endif</p>
    </div>
    <div class="card" style="margin-bottom:18px">
      <div class="card-head"><h2>Timeline</h2></div>
      @foreach($r->events as $e)
        <div class="tl"><i></i><div><b>{{ \App\Models\HealthReport::ASF_STAGES[$e->stage] ?? $e->stage }}</b>
          <small class="muted"> &middot; {{ $e->created_at->format('M d, Y g:i a') }} &middot; {{ $e->user?->name ?? 'System' }}</small>
          @if($e->note)<br><span style="font-size:13px">{{ $e->note }}</span>@endif</div></div>
      @endforeach
    </div>
    <div class="card">
      <div class="card-head"><div><h2>Pig and product movements</h2><p class="sub">This farm's log from 30 days before the report. Use it to trace where pigs or pork may have gone.</p></div></div>
      <div class="tw"><table>
        <tr><th>Date</th><th>Direction</th><th>What</th><th>Qty</th><th>From / to</th><th>Barangay</th><th>Vehicle</th></tr>
        @forelse($movements as $m)
          <tr><td>{{ $m->moved_on->format('M d, Y') }}</td><td>{{ $m->direction === 'in' ? 'In' : 'Out' }}</td><td>{{ \App\Models\PigMovement::KINDS[$m->kind] ?? $m->kind }}</td><td>{{ $m->quantity ?? '-' }}</td><td>{{ $m->party }}</td><td>{{ $m->barangay ?: '-' }}</td><td>{{ $m->vehicle ?: '-' }}</td></tr>
        @empty
          <tr><td colspan="7" class="muted" style="text-align:center;padding:22px">No movements logged by this farm.</td></tr>
        @endforelse
      </table></div>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h2>Farm details</h2></div>
    <p class="sub" style="font-size:12px;margin-bottom:10px">Administrators only. Never shown on the public map.</p>
    <div class="row-item"><span>Code</span><b>{{ $r->user->farm_code }}</b></div>
    <div class="row-item"><span>Farm</span><b>{{ $r->user->farm_name ?: '-' }}</b></div>
    <div class="row-item"><span>Owner</span><b>{{ $r->user->name }}</b></div>
    <div class="row-item"><span>Phone</span><b>{{ $r->user->phone ?: '-' }}</b></div>
    <div class="row-item"><span>Barangay</span><b>{{ $r->barangay }}</b></div>
    <div class="row-item"><span>Pigs affected / dead</span><b>{{ $r->pigs_affected }} / {{ $r->pigs_dead }}</b></div>
    <div class="row-item"><span>Signs</span><b style="text-align:right;font-size:12.5px">{{ collect($r->symptoms)->map(fn ($x) => \App\Models\HealthReport::SYMPTOMS[$x] ?? $x)->implode(', ') ?: '-' }}</b></div>
    @if($r->latitude !== null)
      <div class="row-item"><span>Pin</span><a href="https://www.openstreetmap.org/?mlat={{ $r->latitude }}&mlon={{ $r->longitude }}#map=16/{{ $r->latitude }}/{{ $r->longitude }}" target="_blank" rel="noopener">{{ round($r->latitude, 5) }}, {{ round($r->longitude, 5) }}</a></div>
    @endif
    @if($r->notes)<p style="font-size:13px;margin-top:12px"><b>Farmer's notes:</b> {{ $r->notes }}</p>@endif
  </div>
</div>
@endsection

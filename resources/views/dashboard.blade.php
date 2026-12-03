@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
  $first = explode(' ', trim(auth()->user()->name))[0];
  $attention = count($alerts) + $stats['open_reports'];
  $palette = ['#4d6b3c', '#8aa874', '#b9a15c', '#2d6e8c', '#b3c8a2'];
  $total = max($byStage->sum(), 1);
  $acc = 0; $stops = [];
  foreach ($byStage->values() as $k => $n) {
      $from = round($acc / $total * 100, 2); $acc += $n; $to = round($acc / $total * 100, 2);
      $stops[] = $palette[$k % count($palette)] . " {$from}% {$to}%";
  }
@endphp

<section class="banner">
  <div>
    <h1>Welcome back, {{ $first }}</h1>
    <p>
      {{ auth()->user()->farm_name ?: 'Your farm' }}:
      {{ $stats['pens'] }} {{ \Illuminate\Support\Str::plural('pen', $stats['pens']) }},
      {{ $stats['pigs'] }} active {{ \Illuminate\Support\Str::plural('pig', $stats['pigs']) }}.
      {{ $attention > 0 ? "$attention " . \Illuminate\Support\Str::plural('item', $attention) . ' need your attention today.' : 'Everything looks good right now.' }}
    </p>
  </div>
  <div class="acts">
    <a class="btn light" href="{{ route('pens.create') }}">@include('partials.icon', ['n' => 'plus'])New pen</a>
    <a class="btn outline-light" href="{{ route('health.create') }}">Report health</a>
  </div>
</section>

<div class="grid g4">
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pens'])</div><div><b>{{ $stats['pens'] }}</b><span>Pens</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div><div><b>{{ $stats['pigs'] }}</b><span>Active pigs</span></div></div>
  <div class="card kpi {{ $stats['overcrowded'] ? 'bad' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'ruler'])</div><div><b>{{ $stats['overcrowded'] }}</b><span>Overcrowded pens</span></div></div>
  <div class="card kpi {{ $stats['open_reports'] ? 'warn' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'health'])</div><div><b>{{ $stats['open_reports'] }}</b><span>Open health reports</span></div></div>
</div>

<div class="grid g21">
  <div class="card">
    <div class="card-head">
      <div><h2>Pen occupancy</h2><p class="sub">Pigs compared with recommended room. Farm-wide use: {{ $stats['utilization'] }}%.</p></div>
      <a class="link" href="{{ route('pens.index') }}">All pens @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
    @forelse($occupancy as $o)
      <div class="occ">
        <div class="nm"><a href="{{ route('pens.show', $o['pen']) }}">{{ $o['pen']->name }}</a><small>{{ ucfirst($o['pen']->stage) }} &middot; {{ $o['pen']->area }} m²</small></div>
        <div class="meter {{ $o['pen']->fit_status }}"><i style="width:{{ $o['pct'] }}%"></i></div>
        <div class="ct"><b>{{ $o['count'] }}</b> / {{ $o['capacity'] }}</div>
      </div>
    @empty
      <div class="empty"><div class="ic">@include('partials.icon', ['n' => 'pens'])</div>No pens yet.<br><a href="{{ route('pens.create') }}">Add your first pen</a></div>
    @endforelse
  </div>

  <div class="card">
    <div class="card-head"><div><h2>Needs attention</h2><p class="sub">Alerts, reminders and crowding</p></div></div>
    @if($asfNearby > 0)
      <div class="alert bad">@include('partials.icon', ['n' => 'alert'])
        <div><b>ASF in your barangay</b><br><span style="font-size:12.5px">{{ $asfNearby }} open ASF {{ \Illuminate\Support\Str::plural('case', $asfNearby) }} reported by other farms. Limit visitors and pig movement.</span></div>
        <a class="go" href="{{ route('asf.map') }}">View map</a></div>
    @endif
    @foreach($unreadAlerts as $fa)
      <div class="alert {{ $fa->type === 'asf_confirmed' ? 'bad' : '' }}">@include('partials.icon', ['n' => 'bell'])<div><b>{{ $fa->title }}</b><br><span style="font-size:12.5px">{{ \Illuminate\Support\Str::limit($fa->body, 110) }}</span></div><a class="go" href="{{ route('alerts') }}">Read</a></div>
    @endforeach
    @if($needLocation)
      <div class="alert">@include('partials.icon', ['n' => 'map'])<div><b>Set your farm location</b><br><span style="font-size:12.5px">So you get warned when ASF is confirmed near you. Stays private.</span></div><a class="go" href="{{ route('farm.location') }}">Set</a></div>
    @endif
    @if($overdueTasks > 0)
      <div class="alert">@include('partials.icon', ['n' => 'calendar'])<div><b>{{ $overdueTasks }} overdue {{ \Illuminate\Support\Str::plural('task', $overdueTasks) }}</b><br><span style="font-size:12.5px">Vaccination or treatment is past its date.</span></div><a class="go" href="{{ route('schedule') }}">Open</a></div>
    @endif
    @if(! $bio)
      <div class="alert">@include('partials.icon', ['n' => 'shield'])<div><b>Weekly biosecurity check</b><br><span style="font-size:12.5px">Not done yet this week. It takes one minute.</span></div><a class="go" href="{{ route('biosecurity') }}">Start</a></div>
    @endif
    @forelse($alerts as $a)
      <div class="alert {{ $a['level'] === 'bad' ? 'bad' : '' }}">
        @include('partials.icon', ['n' => 'alert'])
        <div><b>{{ $a['pen']->name }}</b><br><span style="font-size:12.5px">{{ $a['text'] }}</span></div>
        <a class="go" href="{{ route('pens.show', $a['pen']) }}">Open</a>
      </div>
    @empty
      @if($asfNearby == 0 && $unreadAlerts->isEmpty() && ! $needLocation && $overdueTasks == 0 && $bio)
        <div class="empty"><div class="ic">@include('partials.icon', ['n' => 'check'])</div>Everything looks fine right now.</div>
      @endif
    @endforelse
  </div>
</div>

<div class="grid g12">
  <div class="card">
    <div class="card-head"><div><h2>Pigs by stage</h2><p class="sub">Active pigs only</p></div></div>
    @if($byStage->isNotEmpty())
      <div class="donut-wrap">
        <div class="donut" style="background:conic-gradient({{ implode(',', $stops) }})"><div class="c"><b>{{ $stats['pigs'] }}</b><span>pigs</span></div></div>
        <div class="legend">
          @foreach($byStage as $stage => $n)
            <div><i style="background:{{ $palette[$loop->index % count($palette)] }}"></i>{{ ucfirst($stage) }}<b>{{ $n }}</b></div>
          @endforeach
        </div>
      </div>
    @else
      <div class="empty"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div>No active pigs yet.<br><a href="{{ route('pigs.create') }}">Add a pig batch</a></div>
    @endif
  </div>

  <div class="card">
    <div class="card-head">
      <div><h2>Recent health reports</h2><p class="sub">Your latest five</p></div>
      <a class="btn sm" href="{{ route('health.create') }}">@include('partials.icon', ['n' => 'plus'])Report</a>
    </div>
    <div class="tw"><table>
      <tr><th>Date</th><th>Barangay</th><th>Affected</th><th>Severity</th><th>Status</th></tr>
      @forelse($reports as $r)
        <tr><td>{{ $r->reported_on->format('M d, Y') }}</td><td>{{ $r->barangay }}</td><td>{{ $r->pigs_affected }}</td>
          <td><span class="badge b-{{ $r->severity }}">{{ $r->severity }}</span></td><td><span class="badge b-{{ $r->status }}">{{ $r->status }}</span></td></tr>
      @empty
        <tr><td colspan="5" class="muted" style="text-align:center;padding:26px">No reports yet.</td></tr>
      @endforelse
    </table></div>
  </div>
</div>
@endsection

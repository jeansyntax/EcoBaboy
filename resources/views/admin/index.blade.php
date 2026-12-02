@extends('layouts.app')
@section('title', 'Admin overview')
@section('content')
<div class="top"><div><h1>Admin overview</h1><p class="sub">All farms in the system</p></div></div>
<div class="grid g5">
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'users'])</div><div><b>{{ $stats['farmers'] }}</b><span>Farmers</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pens'])</div><div><b>{{ $stats['pens'] }}</b><span>Pens</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div><div><b>{{ $stats['pigs'] }}</b><span>Active pigs</span></div></div>
  <div class="card kpi {{ $stats['overcrowded'] ? 'bad' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'ruler'])</div><div><b>{{ $stats['overcrowded'] }}</b><span>Overcrowded pens</span></div></div>
  <div class="card kpi {{ $stats['open'] ? 'warn' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'health'])</div><div><b>{{ $stats['open'] }}</b><span>Open reports</span></div></div>
  <a class="card kpi {{ $stats['asf'] ? 'bad' : '' }}" href="{{ route('asf.map') }}" style="color:inherit"><div class="ic">@include('partials.icon', ['n' => 'map'])</div><div><b>{{ $stats['asf'] }}</b><span>Open ASF cases</span></div></a>
</div>
<div class="grid g2">
  <div class="card">
    <div class="card-head"><h2>Open reports by barangay</h2></div>
    <div class="tw"><table>
      <tr><th>Barangay</th><th>Reports</th><th>Affected</th><th>Dead</th></tr>
      @forelse($byBarangay as $b)
        <tr><td>{{ $b->barangay }}</td><td>{{ $b->reports }}</td><td>{{ $b->affected }}</td><td>{{ $b->dead }}</td></tr>
      @empty
        <tr><td colspan="4" class="muted">No open reports.</td></tr>
      @endforelse
    </table></div>
  </div>
  <div class="card">
    <div class="card-head"><h2>Urgent open reports</h2></div>
    @forelse($urgent as $r)
      <div class="alert bad">@include('partials.icon', ['n' => 'alert'])<div><b>{{ $r->barangay }}</b> ({{ $r->user->farm_name ?: $r->user->name }}): {{ $r->pigs_affected }} affected, {{ $r->pigs_dead }} dead</div></div>
    @empty
      <p class="muted">Nothing urgent.</p>
    @endforelse
    <a class="link" href="{{ route('admin.reports') }}">See all reports @include('partials.icon', ['n' => 'arrow'])</a>
  </div>
</div>
@endsection

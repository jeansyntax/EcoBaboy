@extends('layouts.app')
@section('title', 'Admin overview')
@section('content')
<div class="top"><div><h1>Admin overview</h1><p class="sub">All farms in the system</p></div></div>
<div class="grid g4" style="margin-bottom:16px">
  <div class="card stat" style="margin:0"><b>{{ $stats['farmers'] }}</b><span>Farmers</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['pens'] }}</b><span>Pens</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['pigs'] }}</b><span>Active pigs</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['overcrowded'] }}</b><span>Overcrowded pens</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['open'] }}</b><span>Open reports</span></div>
</div>
<div class="grid g2">
  <div class="card">
    <h2>Open reports by barangay</h2>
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
    <h2>Urgent open reports</h2>
    @forelse($urgent as $r)
      <div class="alert bad"><div><b>{{ $r->barangay }}</b> ({{ $r->user->farm_name ?: $r->user->name }}): {{ $r->pigs_affected }} affected, {{ $r->pigs_dead }} dead</div></div>
    @empty
      <p class="muted">Nothing urgent.</p>
    @endforelse
    <a href="{{ route('admin.reports') }}">See all reports</a>
  </div>
</div>
@endsection

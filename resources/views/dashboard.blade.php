@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="top">
  <div><h1>Dashboard</h1><p class="sub">{{ auth()->user()->farm_name ?: 'Your farm' }} overview</p></div>
  <div><a class="btn" href="{{ route('pens.create') }}">+ New pen</a></div>
</div>

<div class="grid g4" style="margin-bottom:16px">
  <div class="card stat" style="margin:0"><b>{{ $stats['pens'] }}</b><span>Pens</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['pigs'] }}</b><span>Active pigs</span></div>
  <div class="card stat" style="margin:0"><b style="color:{{ $stats['overcrowded'] ? 'var(--bad)' : 'inherit' }}">{{ $stats['overcrowded'] }}</b><span>Overcrowded pens</span></div>
  <div class="card stat" style="margin:0"><b>{{ $stats['open_reports'] }}</b><span>Open health reports</span></div>
</div>

<div class="grid g2">
  <div class="card">
    <h2>Needs attention</h2>
    @forelse($alerts as $a)
      <div class="alert {{ str_contains($a['text'], 'Overcrowded') ? 'bad' : '' }}">
        <div><b>{{ $a['pen']->name }}</b>: {{ $a['text'] }}</div>
        <a style="margin-left:auto" href="{{ route('pens.show', $a['pen']) }}">Open</a>
      </div>
    @empty
      <p class="muted">All pens look fine right now.</p>
    @endforelse
  </div>

  <div class="card">
    <h2>Your pens</h2>
    @forelse($pens as $pen)
      <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #eee9dc">
        <div><a href="{{ route('pens.show', $pen) }}"><b>{{ $pen->name }}</b></a><br>
          <span class="muted" style="font-size:12px">{{ $pen->pig_count }} pigs, room for {{ $pen->capacity }}</span></div>
        <span class="badge b-{{ $pen->fit_status }}">{{ $pen->fit_status }}</span>
      </div>
    @empty
      <p class="muted">No pens yet. <a href="{{ route('pens.create') }}">Add your first pen</a>.</p>
    @endforelse
  </div>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between"><h2>Recent health reports</h2><a href="{{ route('health.create') }}">+ Report</a></div>
  <div class="tw"><table>
    <tr><th>Date</th><th>Barangay</th><th>Affected</th><th>Severity</th><th>Status</th></tr>
    @forelse($reports as $r)
      <tr><td>{{ $r->reported_on->format('M d, Y') }}</td><td>{{ $r->barangay }}</td><td>{{ $r->pigs_affected }}</td>
        <td><span class="badge b-{{ $r->severity }}">{{ $r->severity }}</span></td><td><span class="badge b-{{ $r->status }}">{{ $r->status }}</span></td></tr>
    @empty
      <tr><td colspan="5" class="muted">No reports yet.</td></tr>
    @endforelse
  </table></div>
</div>
@endsection

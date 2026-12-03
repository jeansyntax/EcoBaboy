@extends('layouts.app')
@section('title', 'Health reports')
@section('content')
<div class="top">
  <div><h1>Health reports</h1><p class="sub">Report sick or dead pigs early. The municipal office sees urgent cases.</p></div>
  <a class="btn" href="{{ route('health.create') }}">@include('partials.icon', ['n' => 'plus'])Report</a>
</div>
<div class="card tw"><table>
  <tr><th>Date</th><th>Pen</th><th>Barangay</th><th>Signs</th><th>Affected</th><th>Dead</th><th>Severity</th><th>Status</th></tr>
  @forelse($reports as $r)
    <tr>
      <td>{{ $r->reported_on->format('M d, Y') }}</td>
      <td>{{ $r->pen?->name ?? '-' }}</td>
      <td>{{ $r->barangay }}</td>
      <td style="font-size:12px">{{ collect($r->symptoms)->map(fn ($s) => \App\Models\HealthReport::SYMPTOMS[$s] ?? $s)->implode(', ') ?: '-' }}</td>
      <td>{{ $r->pigs_affected }}</td>
      <td>{{ $r->pigs_dead }}</td>
      <td><span class="badge b-{{ $r->severity }}">{{ $r->severity }}</span></td>
      <td><span class="badge b-{{ $r->status }}">{{ $r->status }}</span>@if($r->asf_status) <span class="badge b-{{ $r->asf_status }}">ASF {{ strtolower($r->stageLabel() ?? $r->asfLabel()) }}</span>@endif</td>
    </tr>
  @empty
    <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">No reports yet.</td></tr>
  @endforelse
</table></div>
@endsection

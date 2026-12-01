@extends('layouts.app')
@section('title', 'Bedding log')
@section('content')
<div class="top">
  <div><h1>Bedding log</h1><p class="sub">Deep bedding only works when it stays dry and gets turned. Log it here.</p></div>
  <a class="btn" href="{{ route('bedding.create') }}">@include('partials.icon', ['n' => 'plus'])New log</a>
</div>
<form method="GET" class="bar">
  <div style="min-width:200px"><label>Filter by pen</label>
    <select name="pen" onchange="this.form.submit()"><option value="">All pens</option>
      @foreach($pens as $p)<option value="{{ $p->id }}" @selected(request('pen') == $p->id)>{{ $p->name }}</option>@endforeach
    </select></div>
</form>
<div class="card tw"><table>
  <tr><th>Date</th><th>Pen</th><th>Depth</th><th>Moisture</th><th>Temp</th><th>Action</th><th>Notes</th><th></th></tr>
  @forelse($logs as $l)
    <tr>
      <td>{{ $l->logged_at->format('M d, Y') }}</td>
      <td>{{ $l->pen?->name }}</td>
      <td>{{ $l->depth_cm }} cm</td>
      <td><span class="badge {{ $l->moisture === 'wet' ? 'b-overcrowded' : 'b-comfortable' }}">{{ $l->moisture }}</span></td>
      <td>{{ $l->temperature_c ? $l->temperature_c . ' °C' : '-' }}</td>
      <td>{{ ucfirst($l->action) }}</td>
      <td>{{ $l->notes }}</td>
      <td><form method="POST" action="{{ route('bedding.destroy', $l) }}" onsubmit="return confirm('Delete this log?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form></td>
    </tr>
  @empty
    <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">No bedding logs yet.</td></tr>
  @endforelse
</table></div>
@endsection

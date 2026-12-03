@extends('layouts.app')
@section('title', 'Movements')
@section('content')
<div class="top">
  <div><h1>Movement log</h1><p class="sub">Write down every time pigs, pork or other things go in or out of your farm. If ASF appears, this makes tracing possible.</p></div>
  <a class="btn" href="{{ route('movements.create') }}">@include('partials.icon', ['n' => 'plus'])Log movement</a>
</div>
<div class="card tw"><table>
  <tr><th>Date</th><th>Direction</th><th>What</th><th>Qty</th><th>From / to</th><th>Barangay</th><th>Vehicle</th><th></th></tr>
  @forelse($moves as $m)
    <tr>
      <td>{{ $m->moved_on->format('M d, Y') }}</td>
      <td><span class="badge {{ $m->direction === 'in' ? 'b-low' : 'b-watch' }}">{{ $m->direction === 'in' ? 'Coming in' : 'Going out' }}</span></td>
      <td>{{ \App\Models\PigMovement::KINDS[$m->kind] ?? $m->kind }}@if($m->batch) <small class="muted">({{ $m->batch->batch_name }})</small>@endif</td>
      <td>{{ $m->quantity ?? '-' }}</td>
      <td>{{ $m->party }}</td>
      <td>{{ $m->barangay ?: '-' }}</td>
      <td>{{ $m->vehicle ?: '-' }}</td>
      <td><form method="POST" action="{{ route('movements.destroy', $m) }}" onsubmit="return confirm('Delete this entry?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form></td>
    </tr>
  @empty
    <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">Nothing logged yet.</td></tr>
  @endforelse
</table></div>
@endsection

@extends('layouts.app')
@section('title', 'Pig batches')
@section('content')
<div class="top">
  <div><h1>Pig batches</h1><p class="sub">Groups of pigs raised together. Active batches count toward pen capacity.</p></div>
  <a class="btn" href="{{ route('pigs.create') }}">@include('partials.icon', ['n' => 'plus'])New batch</a>
</div>
<div class="card tw"><table>
  <tr><th>Batch</th><th>Pen</th><th>Stage</th><th>Pigs</th><th>Avg kg</th><th>Date in</th><th>Status</th><th></th></tr>
  @forelse($batches as $b)
    <tr>
      <td><a href="{{ route('pigs.show', $b) }}"><b>{{ $b->batch_name }}</b></a></td>
      <td>{{ $b->pen?->name ?? '-' }}</td>
      <td>{{ ucfirst($b->stage) }}</td>
      <td>{{ $b->head_count }}</td>
      <td>{{ $b->avg_weight_kg ? $b->avg_weight_kg + 0 : '-' }}</td>
      <td>{{ $b->date_in->format('M d, Y') }}</td>
      <td><span class="badge b-{{ $b->status }}">{{ $b->status }}</span></td>
      <td style="white-space:nowrap">
        <a class="btn sm" href="{{ route('pigs.show', $b) }}">Records</a>
        <a class="btn sm ghost" href="{{ route('pigs.edit', $b) }}">Edit</a>
        <form method="POST" action="{{ route('pigs.destroy', $b) }}" style="display:inline" onsubmit="return confirm('Delete this batch?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">No batches yet.</td></tr>
  @endforelse
</table></div>
@endsection

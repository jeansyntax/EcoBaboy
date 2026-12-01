@extends('layouts.app')
@section('title', 'Pens')
@section('content')
<div class="top">
  <div><h1>Pens</h1><p class="sub">Each pen is checked against the space its pigs need.</p></div>
  <a class="btn" href="{{ route('pens.create') }}">@include('partials.icon', ['n' => 'plus'])New pen</a>
</div>
<div class="card tw"><table>
  <tr><th>Pen</th><th>Size</th><th>Stage</th><th>Pigs / room for</th><th>Fit</th><th>Bedding</th><th></th></tr>
  @forelse($pens as $pen)
    <tr>
      <td><a href="{{ route('pens.show', $pen) }}"><b>{{ $pen->name }}</b></a></td>
      <td>{{ $pen->length_m + 0 }} × {{ $pen->width_m + 0 }} m<br><span class="muted" style="font-size:12px">{{ $pen->area }} m²</span></td>
      <td>{{ ucfirst($pen->stage) }}</td>
      <td>{{ $pen->pig_count }} / {{ $pen->capacity }}</td>
      <td><span class="badge b-{{ $pen->fit_status }}">{{ $pen->fit_status }}</span></td>
      <td style="font-size:12px">{{ $pen->beddingAlert() ?: 'OK' }}</td>
      <td style="white-space:nowrap">
        <a class="btn sm ghost" href="{{ route('pens.show', $pen) }}">3D view</a>
        <a class="btn sm ghost" href="{{ route('pens.edit', $pen) }}">Edit</a>
        <form method="POST" action="{{ route('pens.destroy', $pen) }}" style="display:inline" onsubmit="return confirm('Delete this pen and its bedding logs?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="muted" style="text-align:center;padding:30px">No pens yet.</td></tr>
  @endforelse
</table></div>
@endsection

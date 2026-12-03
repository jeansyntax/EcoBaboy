@extends('layouts.app')
@section('title', 'Farm biosecurity')
@section('content')
<div class="top"><div><h1>Farm biosecurity scores</h1><p class="sub">Latest weekly check of each farm. Lowest scores first, so you know where to help.</p></div></div>
<div class="card tw" style="margin-bottom:18px"><table>
  <tr><th>Code</th><th>Farm</th><th>Barangay</th><th>Week of</th><th>Score</th><th>Rating</th></tr>
  @forelse($latest as $c)
    @php [$lbl, $cls] = \App\Models\BiosecurityCheck::rating($c->score); @endphp
    <tr><td><b>{{ $c->user->farm_code }}</b></td><td>{{ $c->user->farm_name ?: $c->user->name }}</td><td>{{ $c->user->barangay }}</td><td>{{ $c->week_of->format('M d, Y') }}</td><td><b>{{ $c->score }}</b></td><td><span class="badge b-{{ $cls }}">{{ $lbl }}</span></td></tr>
  @empty
    <tr><td colspan="6" class="muted" style="text-align:center;padding:26px">No checks submitted yet.</td></tr>
  @endforelse
</table></div>
@if($never->count())
<div class="card">
  <div class="card-head"><div><h2>Never done a check</h2><p class="sub">{{ $never->count() }} farm(s)</p></div></div>
  @foreach($never as $u)<div class="row-item"><div><b>{{ $u->farm_code }}</b> {{ $u->farm_name ?: $u->name }}</div><small>{{ $u->barangay }}</small></div>@endforeach
</div>
@endif
@endsection

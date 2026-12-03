@extends('layouts.app')
@section('title', 'Biosecurity')
@section('content')
@php $Q = \App\Models\BiosecurityCheck::QUESTIONS; $ans = $current?->answers ?? []; @endphp
<div class="top"><div><h1>Weekly biosecurity check</h1><p class="sub">Week of {{ $week->format('M d, Y') }}. Answer honestly: the score is for you to improve, and low scores help your municipal office know where to help.</p></div></div>
<div class="grid g21">
  <div class="card">
    <form method="POST" action="{{ route('biosecurity.save') }}">
      @csrf
      <div class="qlist">
        @foreach($Q as $k => $text)
          <label class="chk q"><input type="checkbox" name="a[{{ $k }}]" value="1" @checked(old("a.$k", $ans[$k] ?? false))> {{ $text }}</label>
        @endforeach
      </div>
      <p class="sub" style="font-size:12px;margin:12px 0">Tick what you did this week. These are common ASF protection practices. Follow the guidance of your municipal vet or the BAI.</p>
      <button class="btn" type="submit">{{ $current ? 'Update this week' : 'Save this week' }}</button>
    </form>
  </div>
  <div class="card">
    <div class="card-head"><h2>Your score</h2></div>
    @if($current)
      @php [$lbl, $cls] = \App\Models\BiosecurityCheck::rating($current->score); @endphp
      <div class="score">{{ $current->score }}<small>/100</small></div>
      <span class="badge b-{{ $cls }}">{{ $lbl }}</span>
    @else
      <p class="muted">Not done yet this week.</p>
    @endif
    <div class="card-head" style="margin-top:22px"><h2>History</h2></div>
    @forelse($history as $h)
      @php [$lbl, $cls] = \App\Models\BiosecurityCheck::rating($h->score); @endphp
      <div class="row-item"><div>Week of {{ $h->week_of->format('M d') }}</div><div><b>{{ $h->score }}</b> <span class="badge b-{{ $cls }}">{{ $lbl }}</span></div></div>
    @empty
      <p class="muted">No checks yet.</p>
    @endforelse
  </div>
</div>
@endsection

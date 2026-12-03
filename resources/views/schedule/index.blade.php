@extends('layouts.app')
@section('title', 'Schedule')
@section('content')
@php
  $row = function ($t, $late = false) {
    return $t;
  };
@endphp
<div class="top">
  <div><h1>Vaccination and treatment schedule</h1><p class="sub">Never miss a vaccine, deworming or treatment. Dates are reminders only: your vet decides products and doses.</p></div>
  <a class="btn" href="{{ route('schedule.create') }}">@include('partials.icon', ['n' => 'plus'])Add task</a>
</div>
@if($batches->count())
<div class="card" style="margin-bottom:18px">
  <form method="POST" action="{{ route('schedule.template') }}" class="bar" style="margin:0">
    @csrf
    <div style="flex:1;min-width:200px"><label>Add a suggested starting schedule for a batch</label>
      <select name="pig_batch_id">@foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->batch_name }} (in {{ $b->date_in->format('M d') }})</option>@endforeach</select></div>
    <button class="btn ghost" type="submit">Add suggested tasks</button>
  </form>
</div>
@endif
@foreach([['Overdue', $overdue, true], ['Coming up', $upcoming, false], ['Recently done', $done, false]] as [$label, $list, $late])
  <div class="card" style="margin-bottom:18px">
    <div class="card-head"><h2>{{ $label }}</h2></div>
    @forelse($list as $t)
      <div class="row-item">
        <div><b>{{ $t->title }}</b><br><small>{{ \App\Models\HealthTask::TYPES[$t->type] ?? $t->type }}@if($t->batch) &middot; {{ $t->batch->batch_name }}@endif &middot;
          @if($t->done_on) done {{ $t->done_on->format('M d, Y') }} @else due {{ $t->due_on->format('M d, Y') }} @endif
          @if($t->note) &middot; {{ $t->note }}@endif</small></div>
        <div style="display:flex;gap:6px;align-items:center">
          @if($late)<span class="badge b-urgent">overdue</span>@endif
          @unless($t->done_on)<form method="POST" action="{{ route('schedule.done', $t) }}">@csrf<button class="btn sm">Done</button></form>@endunless
          <form method="POST" action="{{ route('schedule.destroy', $t) }}" onsubmit="return confirm('Delete this task?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form>
        </div>
      </div>
    @empty
      <p class="muted">{{ $label === 'Overdue' ? 'Nothing overdue.' : 'Nothing here.' }}</p>
    @endforelse
  </div>
@endforeach
@endsection

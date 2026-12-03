@extends('layouts.app')
@section('title', 'Add task')
@section('content')
<div class="top"><div><h1>Add a task</h1></div></div>
<div class="card">
  <form method="POST" action="{{ route('schedule.store') }}" class="form">
    @csrf
    <div><label>Type</label><select name="type">@foreach(\App\Models\HealthTask::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div><label>What</label><input name="title" value="{{ old('title') }}" placeholder="e.g. Deworming for Batch 1" required></div>
    <div><label>Due date</label><input type="date" name="due_on" value="{{ old('due_on', now()->format('Y-m-d')) }}" required></div>
    <div><label>Batch (optional)</label><select name="pig_batch_id"><option value="">Whole farm</option>@foreach($batches as $b)<option value="{{ $b->id }}" @selected((string) old('pig_batch_id') === (string) $b->id)>{{ $b->batch_name }}</option>@endforeach</select></div>
    <div class="full"><label>Note (optional)</label><input name="note" maxlength="255" value="{{ old('note') }}"></div>
    <div class="full"><button class="btn" type="submit">Save task</button> <a class="btn ghost" href="{{ route('schedule') }}">Cancel</a></div>
  </form>
</div>
@endsection

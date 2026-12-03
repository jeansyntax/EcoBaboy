@extends('layouts.app')
@section('title', 'Log movement')
@section('content')
<div class="top"><div><h1>Log a movement</h1><p class="sub">Pigs, pork or anything that moves between your farm and somewhere else.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('movements.store') }}" class="form">
    @csrf
    <div><label>Date</label><input type="date" name="moved_on" value="{{ old('moved_on', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required></div>
    <div><label>Direction</label>
      <select name="direction"><option value="in" @selected(old('direction') === 'in')>Coming IN to my farm</option><option value="out" @selected(old('direction') === 'out')>Going OUT of my farm</option></select></div>
    <div><label>What</label>
      <select name="kind">@foreach(\App\Models\PigMovement::KINDS as $k => $v)<option value="{{ $k }}" @selected(old('kind') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div><label>How many (optional)</label><input type="number" min="1" name="quantity" value="{{ old('quantity') }}"></div>
    <div><label>Came from / went to</label><input name="party" value="{{ old('party') }}" placeholder="Name of farm, buyer, market or slaughterhouse" required></div>
    <div><label>Their barangay (optional)</label><input name="barangay" value="{{ old('barangay') }}"></div>
    <div><label>Vehicle plate (optional)</label><input name="vehicle" maxlength="40" value="{{ old('vehicle') }}"></div>
    <div><label>Batch (optional)</label>
      <select name="pig_batch_id"><option value="">Not linked</option>@foreach($batches as $b)<option value="{{ $b->id }}" @selected((string) old('pig_batch_id') === (string) $b->id)>{{ $b->batch_name }}</option>@endforeach</select></div>
    <div class="full"><label>Note (optional)</label><input name="note" maxlength="255" value="{{ old('note') }}"></div>
    <div class="full"><button class="btn" type="submit">Save</button> <a class="btn ghost" href="{{ route('movements.index') }}">Cancel</a></div>
  </form>
  <p class="sub" style="font-size:12px;margin-top:12px">This log does not change your pig count. If you sold pigs, also add a sale on the batch page.</p>
</div>
@endsection

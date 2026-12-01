@php $p = $pig ?? null; @endphp
<form method="POST" action="{{ $action }}" class="form">
  @csrf
  @if(!empty($method)) @method($method) @endif
  <div><label>Batch name</label><input name="batch_name" value="{{ old('batch_name', $p?->batch_name) }}" required></div>
  <div><label>Pen</label>
    <select name="pen_id"><option value="">Not assigned</option>
      @foreach($pens as $pen)<option value="{{ $pen->id }}" @selected((string) old('pen_id', $p?->pen_id) === (string) $pen->id)>{{ $pen->name }}</option>@endforeach
    </select></div>
  <div><label>Stage</label>
    <select name="stage">@foreach($standards as $k => $s)<option value="{{ $k }}" @selected(old('stage', $p?->stage ?? 'grower') === $k)>{{ $s['label'] }}</option>@endforeach</select></div>
  <div><label>Number of pigs</label><input type="number" min="1" max="500" name="head_count" value="{{ old('head_count', $p?->head_count) }}" required></div>
  <div><label>Average weight (kg)</label><input type="number" step="0.1" min="0" name="avg_weight_kg" value="{{ old('avg_weight_kg', $p?->avg_weight_kg) }}"></div>
  <div><label>Date in</label><input type="date" name="date_in" value="{{ old('date_in', $p?->date_in?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
  <div><label>Status</label>
    <select name="status">@foreach(['active', 'sold', 'died'] as $s)<option value="{{ $s }}" @selected(old('status', $p?->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
  <div class="full"><label>Notes</label><textarea name="notes" rows="3">{{ old('notes', $p?->notes) }}</textarea></div>
  <div class="full"><button class="btn" type="submit">Save batch</button> <a class="btn ghost" href="{{ route('pigs.index') }}">Cancel</a></div>
</form>

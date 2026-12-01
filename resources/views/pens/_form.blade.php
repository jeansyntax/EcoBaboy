@php $p = $pen ?? null; @endphp
<form method="POST" action="{{ $action }}" class="form">
  @csrf
  @if(!empty($method)) @method($method) @endif
  <div><label>Pen name</label><input name="name" value="{{ old('name', $p?->name) }}" required></div>
  <div><label>Pig stage</label>
    <select name="stage" id="stageSel">
      @foreach($standards as $key => $s)
        <option value="{{ $key }}" @selected(old('stage', $p?->stage ?? 'grower') === $key)>{{ $s['label'] }} ({{ $s['range'] }})</option>
      @endforeach
    </select></div>
  <div><label>Length (m)</label><input type="number" step="0.01" min="1" max="50" name="length_m" value="{{ old('length_m', $p?->length_m ?? 4) }}" required></div>
  <div><label>Width (m)</label><input type="number" step="0.01" min="1" max="50" name="width_m" value="{{ old('width_m', $p?->width_m ?? 3) }}" required></div>
  <div><label>Space per pig (m²)</label><input type="number" step="0.01" min="0.1" max="10" name="space_per_pig" id="spaceIn" value="{{ old('space_per_pig', $p?->space_per_pig) }}" placeholder="Auto from stage"></div>
  <div class="full"><label>Notes</label><textarea name="notes" rows="3">{{ old('notes', $p?->notes) }}</textarea></div>
  <div class="full"><button class="btn" type="submit">Save pen</button> <a class="btn ghost" href="{{ route('pens.index') }}">Cancel</a></div>
</form>
<script>
  const STD = @json($standards);
  document.getElementById('stageSel').addEventListener('change', function () {
    if (STD[this.value]) document.getElementById('spaceIn').value = STD[this.value].space;
  });
</script>

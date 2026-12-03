@extends('layouts.app')
@section('title', $pig->batch_name)
@section('content')
@php $peso = fn ($n) => '₱' . number_format($n, 2); @endphp
<div class="top">
  <div><h1>{{ $pig->batch_name }}</h1><p class="sub">{{ ucfirst($pig->stage) }} &middot; {{ $pig->pen?->name ?? 'No pen' }} &middot; in since {{ $pig->date_in->format('M d, Y') }} &middot; <span class="badge b-{{ $pig->status }}">{{ $pig->status }}</span></p></div>
  <div><a class="btn ghost" href="{{ route('pigs.index') }}">Back</a><a class="btn ghost" href="{{ route('pigs.edit', $pig) }}">Edit batch</a></div>
</div>
@if($s['recent_deaths'] >= 3)
  <div class="alert bad">@include('partials.icon', ['n' => 'alert'])<div><b>{{ $s['recent_deaths'] }} pigs died in the last 7 days</b><br><span style="font-size:12.5px">If they had high fever, red skin or bleeding, report it as suspected ASF right away.</span></div><a class="go" href="{{ route('health.create') }}">Report</a></div>
@endif
<div class="grid g4">
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div><div><b>{{ $s['current'] }}<small style="font-size:14px;font-weight:500"> / {{ $s['initial'] }}</small></b><span>Pigs now / started</span></div></div>
  <div class="card kpi {{ $s['mortality'] >= 10 ? 'bad' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'alert'])</div><div><b>{{ $s['deaths'] }} <small style="font-size:14px;font-weight:500">({{ number_format($s['mortality'], 1) }}%)</small></b><span>Deaths (mortality)</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'chart'])</div><div><b>{{ $peso($s['sales']) }}</b><span>Sales ({{ $s['sold'] }} sold)</span></div></div>
  <div class="card kpi {{ $s['profit'] < 0 ? 'bad' : '' }}"><div class="ic">@include('partials.icon', ['n' => 'clipboard'])</div><div><b>{{ $s['profit'] < 0 ? '-' : '' }}{{ $peso(abs($s['profit'])) }}</b><span>Profit / loss so far</span></div></div>
</div>
<p class="sub" style="margin:-4px 0 18px;font-size:12.5px">Profit = sales minus feed and other expenses you recorded here. Feed so far: {{ rtrim(rtrim(number_format($s['feed_kg'], 1), '0'), '.') }} kg ({{ $peso($s['feed_cost']) }}). Other expenses: {{ $peso($s['expenses']) }}.@if($s['weight']) Latest weight check: {{ $s['weight'] + 0 }} kg.@endif</p>
<div class="grid g12">
  <div class="card">
    <div class="card-head"><div><h2>Add a record</h2></div></div>
    <form method="POST" action="{{ route('pigs.records.store', $pig) }}" class="form" style="grid-template-columns:1fr">
      @csrf
      <div><label>What happened</label>
        <select name="type" id="rtype">@foreach(\App\Models\BatchRecord::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type') === $k)>{{ $v }}</option>@endforeach</select></div>
      <div><label>Date</label><input type="date" name="recorded_on" value="{{ old('recorded_on', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required></div>
      <div><label id="qlabel">Quantity</label><input type="number" step="0.01" min="0" name="quantity" value="{{ old('quantity') }}"></div>
      <div><label id="alabel">Amount (₱)</label><input type="number" step="0.01" min="0" name="amount" value="{{ old('amount') }}"></div>
      <div><label>Note (optional)</label><input name="note" maxlength="255" value="{{ old('note') }}" placeholder="e.g. suspected cause, buyer, feed brand"></div>
      <div><button class="btn" type="submit">Save record</button></div>
    </form>
  </div>
  <div class="card">
    <div class="card-head"><div><h2>Records</h2><p class="sub">Newest first. Deaths and sales change the pig count.</p></div></div>
    <div class="tw"><table>
      <tr><th>Date</th><th>Type</th><th>Quantity</th><th>Amount</th><th>Note</th><th></th></tr>
      @forelse($recs as $x)
        <tr>
          <td>{{ $x->recorded_on->format('M d, Y') }}</td>
          <td>{{ \App\Models\BatchRecord::TYPES[$x->type] ?? $x->type }}</td>
          <td>{{ $x->quantity !== null ? ($x->quantity + 0) . ['feed' => ' kg', 'weight' => ' kg', 'death' => ' pigs', 'sale' => ' pigs'][$x->type] ?? '' : '-' }}</td>
          <td>{{ $x->amount !== null ? $peso($x->amount) : '-' }}</td>
          <td style="font-size:12.5px">{{ $x->note ?: '-' }}</td>
          <td><form method="POST" action="{{ route('pigs.records.destroy', [$pig, $x]) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn sm red">Delete</button></form></td>
        </tr>
      @empty
        <tr><td colspan="6" class="muted" style="text-align:center;padding:26px">No records yet.</td></tr>
      @endforelse
    </table></div>
  </div>
</div>
@push('scripts')
<script>
(function(){
  var t=document.getElementById('rtype'),q=document.getElementById('qlabel'),a=document.getElementById('alabel');
  var L={feed:['Feed (kg)','Cost of feed (₱)'],weight:['Average weight (kg)','Amount (not needed)'],death:['Number of pigs that died','Amount (not needed)'],sale:['Number of pigs sold','Money received (₱)'],expense:['Quantity (optional)','Amount spent (₱)']};
  function s(){var l=L[t.value];q.textContent=l[0];a.textContent=l[1];}
  t.addEventListener('change',s);s();
})();
</script>
@endpush
@endsection

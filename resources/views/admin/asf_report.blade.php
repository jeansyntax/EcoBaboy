@extends('layouts.app')
@section('title', 'ASF reports')
@section('content')
@php $q = request()->only('year', 'month', 'barangay'); @endphp
<div class="top noprint">
  <div><h1>ASF reports and export</h1><p class="sub">A summary for the municipal agriculture office or the BAI. Print it or save it as PDF, or download the full list for Excel.</p></div>
  <div><a class="btn ghost" href="{{ route('admin.asf.export', $q) }}">Download Excel (CSV)</a><button class="btn" type="button" onclick="window.print()">Print / save as PDF</button></div>
</div>
<form method="GET" class="bar noprint">
  <div><label>Year</label><select name="year">@foreach($years as $y)<option value="{{ $y }}" @selected((int) request('year', now()->year) === $y)>{{ $y }}</option>@endforeach</select></div>
  <div><label>Month</label><select name="month"><option value="">All months</option>@foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $i => $m)<option value="{{ $i + 1 }}" @selected((string) request('month') === (string) ($i + 1))>{{ $m }}</option>@endforeach</select></div>
  <div><label>Barangay</label><input name="barangay" value="{{ request('barangay') }}"></div>
  <button class="btn" type="submit">Apply</button>
</form>
@php
  $scope = 'Year ' . request('year', now()->year);
  if (request('month')) { $scope .= ', month ' . request('month'); }
  if (request('barangay')) { $scope .= ', barangay ' . request('barangay'); }
@endphp
<div class="printonly"><h1>ECO BABOY: ASF summary</h1><p>{{ $scope }}. Printed {{ now()->format('M d, Y g:i a') }}.</p></div>
<div class="grid g4">
  <div class="card kpi bad"><div class="ic">@include('partials.icon', ['n' => 'alert'])</div><div><b>{{ $totals['confirmed'] }}</b><span>Confirmed</span></div></div>
  <div class="card kpi warn"><div class="ic">@include('partials.icon', ['n' => 'health'])</div><div><b>{{ $totals['suspected'] }}</b><span>Suspected</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'pigs'])</div><div><b>{{ $totals['affected'] }}</b><span>Pigs affected</span></div></div>
  <div class="card kpi"><div class="ic">@include('partials.icon', ['n' => 'alert'])</div><div><b>{{ $totals['dead'] }}</b><span>Pigs dead</span></div></div>
</div>
<div class="card" style="margin-bottom:18px">
  <div class="card-head"><h2>By barangay</h2></div>
  <div class="tw"><table>
    <tr><th>Barangay</th><th>Cases</th><th>Confirmed</th><th>Pigs affected</th><th>Pigs dead</th></tr>
    @forelse($byBarangay as $b)<tr><td>{{ $b['name'] }}</td><td>{{ $b['cases'] }}</td><td>{{ $b['confirmed'] }}</td><td>{{ $b['affected'] }}</td><td>{{ $b['dead'] }}</td></tr>
    @empty<tr><td colspan="5" class="muted" style="text-align:center;padding:22px">No cases for these filters.</td></tr>@endforelse
  </table></div>
</div>
<div class="card">
  <div class="card-head"><div><h2>Cases</h2><p class="sub">Farm codes only. Names are in the Excel download.</p></div></div>
  <div class="tw"><table>
    <tr><th>Code</th><th>Date</th><th>Barangay</th><th>Status</th><th>Stage</th><th>Affected</th><th>Dead</th><th class="noprint"></th></tr>
    @forelse($cases as $c)
      <tr><td><b>{{ $c->user->farm_code }}</b></td><td>{{ $c->reported_on->format('M d, Y') }}</td><td>{{ $c->barangay }}</td>
        <td><span class="badge b-{{ $c->asf_status }}">{{ strtolower($c->asfLabel()) }}</span></td><td>{{ $c->stageLabel() ?? '-' }}</td><td>{{ $c->pigs_affected }}</td><td>{{ $c->pigs_dead }}</td>
        <td class="noprint"><a class="btn sm ghost" href="{{ route('admin.asf.case', $c) }}">Open</a></td></tr>
    @empty<tr><td colspan="8" class="muted" style="text-align:center;padding:22px">No cases.</td></tr>@endforelse
  </table></div>
</div>
@endsection

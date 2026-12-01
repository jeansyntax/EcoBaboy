@extends('layouts.app')
@section('title', 'Space standards')
@section('content')
<div class="top"><div><h1>Space standards</h1>
  <p class="sub">Space needed per pig. Starting values only, replace them with figures from the BAI or your municipal vet.</p></div></div>
<div class="card">
  <form method="POST" action="{{ route('admin.standards.save') }}" class="tw">
    @csrf
    <table>
      <tr><th>Stage</th><th>Label</th><th>Weight range</th><th>Space per pig (m²)</th></tr>
      @foreach($rows as $r)
        <tr>
          <td>{{ ucfirst($r->stage) }}</td>
          <td><input name="s[{{ $r->stage }}][label]" value="{{ $r->label }}" required></td>
          <td><input name="s[{{ $r->stage }}][weight_range]" value="{{ $r->weight_range }}"></td>
          <td><input type="number" step="0.05" min="0.1" max="10" name="s[{{ $r->stage }}][space]" value="{{ $r->space_per_pig + 0 }}" required></td>
        </tr>
      @endforeach
    </table>
    <p style="margin-top:18px"><button class="btn" type="submit">Save changes</button></p>
  </form>
</div>
@endsection

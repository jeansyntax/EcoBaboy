@extends('layouts.app')
@section('title', 'All reports')
@section('content')
<div class="top"><div><h1>All health reports</h1></div></div>
<form method="GET" class="bar">
  <div><label>Status</label>
    <select name="status"><option value="">All</option>
      <option value="open" @selected(request('status') === 'open')>Open</option>
      <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option></select></div>
  <div><label>Barangay</label><input name="barangay" value="{{ request('barangay') }}"></div>
  <label class="chk" style="height:42px"><input type="checkbox" name="asf" value="1" @checked(request('asf'))> ASF only</label>
  <button class="btn" type="submit">Filter</button>
</form>
<div class="card tw"><table>
  <tr><th>Date</th><th>Farm</th><th>Barangay</th><th>Affected</th><th>Dead</th><th>Severity</th><th>Status</th><th>ASF</th><th></th></tr>
  @forelse($reports as $r)
    <tr>
      <td>{{ $r->reported_on->format('M d, Y') }}</td>
      <td>{{ $r->user->farm_name ?: $r->user->name }}</td>
      <td>{{ $r->barangay }}</td>
      <td>{{ $r->pigs_affected }}</td>
      <td>{{ $r->pigs_dead }}</td>
      <td><span class="badge b-{{ $r->severity }}">{{ $r->severity }}</span></td>
      <td><span class="badge b-{{ $r->status }}">{{ $r->status }}</span></td>
      <td>
        @if($r->asf_status)
          <form method="POST" action="{{ route('admin.asf.set', $r) }}" style="display:flex;gap:6px;align-items:center">@csrf
            <select name="asf_status" aria-label="ASF status" style="padding:5px 8px;width:auto">
              @foreach(\App\Models\HealthReport::ASF_STATUSES as $k => $label)<option value="{{ $k }}" @selected($r->asf_status === $k)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn sm ghost">Save</button>
          </form>
        @else <span class="muted">-</span> @endif
      </td>
      <td>@if($r->status === 'open')<form method="POST" action="{{ route('admin.resolve', $r) }}">@csrf<button class="btn sm">Mark resolved</button></form>@endif</td>
    </tr>
  @empty
    <tr><td colspan="9" class="muted" style="text-align:center;padding:30px">No reports found.</td></tr>
  @endforelse
</table></div>
@endsection

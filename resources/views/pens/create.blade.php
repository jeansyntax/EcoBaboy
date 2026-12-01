@extends('layouts.app')
@section('title', 'New pen')
@section('content')
<div class="top"><div><h1>New pen</h1><p class="sub">Enter the pen size, then preview it in 3D on the next page.</p></div></div>
<div class="card">
  @include('pens._form', ['action' => route('pens.store'), 'pen' => null, 'method' => null])
</div>
@endsection

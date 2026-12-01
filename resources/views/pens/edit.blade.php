@extends('layouts.app')
@section('title', 'Edit pen')
@section('content')
<div class="top"><div><h1>Edit {{ $pen->name }}</h1></div></div>
<div class="card">
  @include('pens._form', ['action' => route('pens.update', $pen), 'method' => 'PUT'])
</div>
@endsection

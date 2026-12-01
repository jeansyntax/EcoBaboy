@extends('layouts.app')
@section('title', 'New pig batch')
@section('content')
<div class="top"><div><h1>New pig batch</h1></div></div>
<div class="card">@include('pigs._form', ['action' => route('pigs.store'), 'pig' => null, 'method' => null])</div>
@endsection

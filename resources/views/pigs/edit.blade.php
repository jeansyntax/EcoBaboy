@extends('layouts.app')
@section('title', 'Edit pig batch')
@section('content')
<div class="top"><div><h1>Edit {{ $pig->batch_name }}</h1></div></div>
<div class="card">@include('pigs._form', ['action' => route('pigs.update', $pig), 'method' => 'PUT'])</div>
@endsection

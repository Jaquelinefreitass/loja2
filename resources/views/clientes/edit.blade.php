@extends('layouts.app')
@section('title','Editar Cliente')
@section('content')
<h2>Editar Cliente #{{ $cliente->id }}</h2>
<form method="POST" action="{{ route('clientes.update',$cliente) }}">
  @method('PUT')
  @include('clientes._form', ['cliente'=>$cliente])
</form>
@endsection

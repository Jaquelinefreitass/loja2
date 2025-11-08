@extends('layouts.app')
@section('title','Novo Cliente')
@section('content')
<h2>Novo Cliente</h2>
<form method="POST" action="{{ route('clientes.store') }}">
  @include('clientes._form', ['cliente'=>null])
</form>
@endsection

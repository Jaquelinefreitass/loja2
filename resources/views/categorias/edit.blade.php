@extends('layouts.app')
@section('title','Editar Categoria')
@section('content')
<h2>Editar Categoria #{{ $categoria->id }}</h2>
<form method="POST" action="{{ route('categorias.update',$categoria) }}">
  @method('PUT')
  @include('categorias._form', ['categoria'=>$categoria])
</form>
@endsection

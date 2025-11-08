@extends('layouts.app')
@section('title','Nova Categoria')
@section('content')
<h2>Nova Categoria</h2>
<form method="POST" action="{{ route('categorias.store') }}">
  @include('categorias._form', ['categoria'=>null])
</form>
@endsection

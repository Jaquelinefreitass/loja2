@extends('layouts.app')
@section('title','Categoria')
@section('content')
<h2>Categoria #{{ $categoria->id }}</h2>
<p><strong>Nome:</strong> {{ $categoria->nome }}</p>
<p><a href="{{ route('categorias.edit',$categoria) }}">Editar</a> · <a href="{{ route('categorias.index') }}">Voltar</a></p>
@endsection

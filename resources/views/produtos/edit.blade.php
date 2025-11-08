@extends('layouts.app')
@section('title','Editar Produto')

@section('content')
  <h2>Editar Produto #{{ $produto->id }}</h2>
  <form method="POST" action="{{ route('produtos.update', $produto) }}">
    @method('PUT')
    @include('produtos._form', ['produto' => $produto]) {{-- usa o form de PRODUTOS --}}
  </form>
@endsection

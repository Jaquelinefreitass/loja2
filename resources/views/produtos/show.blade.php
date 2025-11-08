@extends('layouts.app')
@section('title','Produto')

@section('content')
<h2>Produto #{{ $produto->id }}</h2>

<ul>
  <li><strong>Nome:</strong> {{ $produto->nome }}</li>
  <li><strong>Categoria:</strong> {{ $produto->categoria?->nome }}</li>
  <li><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</li>
  <li><strong>Estoque:</strong> {{ $produto->estoque }}</li>
</ul>

<p>
  <a href="{{ route('produtos.edit', $produto) }}">Editar</a>
  ·
  <a href="{{ route('produtos.index') }}">Voltar</a>
</p>
@endsection

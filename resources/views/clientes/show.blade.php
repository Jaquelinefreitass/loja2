@extends('layouts.app')
@section('title','Cliente')
@section('content')
<h2>Cliente #{{ $cliente->id }}</h2>
<ul>
  <li><strong>Nome:</strong> {{ $cliente->nome }}</li>
  <li><strong>E-mail:</strong> {{ $cliente->email }}</li>
  <li><strong>Telefone:</strong> {{ $cliente->telefone ?: '—' }}</li>
</ul>
<p><a href="{{ route('clientes.edit',$cliente) }}">Editar</a> · <a href="{{ route('clientes.index') }}">Voltar</a></p>
@endsection

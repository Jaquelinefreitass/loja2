@extends('layouts.app')
@section('title','Novo Produto')

@section('content')
<h2>Novo Produto</h2>
<form method="POST" action="{{ route('produtos.store') }}">
  @include('produtos._form', ['produto' => null])
</form>
@endsection

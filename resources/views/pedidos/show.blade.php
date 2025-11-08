@extends('layouts.app')
@section('title','Pedido')
@section('content')
<h2>Pedido #{{ $pedido->id }}</h2>
<ul>
  <li><strong>Cliente:</strong> {{ $pedido->cliente?->nome }}</li>
  <li><strong>Status:</strong> {{ $pedido->status }}</li>
  <li><strong>Total:</strong> R$ {{ number_format($pedido->total,2,',','.') }}</li>
</ul>

<h3>Itens</h3>
<table>
  <thead><tr><th>Produto</th><th>Qtde</th><th>Preço</th><th>Subtotal</th></tr></thead>
  <tbody>
    @foreach($pedido->itens as $i)
    <tr>
      <td>{{ $i->produto?->nome }}</td>
      <td>{{ $i->quantidade }}</td>
      <td>R$ {{ number_format($i->preco_unitario,2,',','.') }}</td>
      <td>R$ {{ number_format($i->subtotal,2,',','.') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<p><a href="{{ route('pedidos.edit',$pedido) }}">Editar</a> · <a href="{{ route('pedidos.index') }}">Voltar</a></p>
@endsection

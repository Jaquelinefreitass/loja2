@extends('layouts.app')
@section('title','Pedidos')
@section('content')
<header style="display:flex;justify-content:space-between;align-items:center">
  <h2>Pedidos</h2>
  <a href="{{ route('pedidos.create') }}" role="button">Novo</a>
</header>

<table>
  <thead><tr><th>ID</th><th>Cliente</th><th>Status</th><th>Total</th><th>Criação</th><th></th></tr></thead>
  <tbody>
    @forelse($pedidos as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td>{{ $p->cliente?->nome }}</td>
      <td>{{ $p->status }}</td>
      <td>R$ {{ number_format($p->total,2,',','.') }}</td>
      <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
      <td style="white-space:nowrap">
        <a href="{{ route('pedidos.show',$p) }}">Ver</a> ·
        <a href="{{ route('pedidos.edit',$p) }}">Editar</a>
        <form action="{{ route('pedidos.destroy',$p) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('Excluir pedido #{{ $p->id }}?')">Excluir</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6">Nenhum pedido.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $pedidos->links() }}
@endsection

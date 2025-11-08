@extends('layouts.app')
@section('title','Produtos')
@section('content')
<header style="display:flex;justify-content:space-between;align-items:center">
  <h2>Produtos</h2>
  <a href="{{ route('produtos.create') }}" role="button">Novo</a>
</header>

<table>
  <thead><tr><th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th></th></tr></thead>
  <tbody>
    @forelse($produtos as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td><a href="{{ route('produtos.show',$p) }}">{{ $p->nome }}</a></td>
      <td>{{ $p->categoria?->nome }}</td>
      <td>R$ {{ number_format($p->preco,2,',','.') }}</td>
      <td>{{ $p->estoque }}</td>
      <td style="white-space:nowrap">
        <a href="{{ route('produtos.edit',$p) }}">Editar</a>
        <form action="{{ route('produtos.destroy',$p) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('Excluir produto #{{ $p->id }}?')">Excluir</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6">Nenhum produto.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $produtos->links() }}
@endsection

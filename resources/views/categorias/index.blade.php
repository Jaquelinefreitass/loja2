@extends('layouts.app')
@section('title','Categorias')
@section('content')
<header style="display:flex;justify-content:space-between;align-items:center">
  <h2>Categorias</h2>
  <a href="{{ route('categorias.create') }}" role="button">Nova</a>
</header>

<table>
  <thead><tr><th>ID</th><th>Nome</th><th>Produtos</th><th></th></tr></thead>
  <tbody>
    @forelse($categorias as $c)
    <tr>
      <td>{{ $c->id }}</td>
      <td><a href="{{ route('categorias.show',$c) }}">{{ $c->nome }}</a></td>
      <td>{{ $c->produtos_count }}</td>
      <td style="white-space:nowrap">
        <a href="{{ route('categorias.edit',$c) }}">Editar</a>
        <form action="{{ route('categorias.destroy',$c) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('Excluir categoria #{{ $c->id }}?')">Excluir</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="4">Nenhuma categoria.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $categorias->links() }}
@endsection

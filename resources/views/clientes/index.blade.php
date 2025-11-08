@extends('layouts.app')
@section('title','Clientes')
@section('content')
<header style="display:flex;justify-content:space-between;align-items:center">
  <h2>Clientes</h2>
  <a href="{{ route('clientes.create') }}" role="button">Novo</a>
</header>

<table>
  <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th></th></tr></thead>
  <tbody>
    @forelse($clientes as $c)
    <tr>
      <td>{{ $c->id }}</td>
      <td><a href="{{ route('clientes.show',$c) }}">{{ $c->nome }}</a></td>
      <td>{{ $c->email }}</td>
      <td>{{ $c->telefone }}</td>
      <td style="white-space:nowrap">
        <a href="{{ route('clientes.edit',$c) }}">Editar</a>
        <form action="{{ route('clientes.destroy',$c) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('Excluir cliente #{{ $c->id }}?')">Excluir</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="5">Nenhum cliente.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $clientes->links() }}
@endsection

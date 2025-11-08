@extends('layouts.app')
@section('title','Editar Pedido')
@section('content')
<h2>Editar Pedido #{{ $pedido->id }}</h2>
<form method="POST" action="{{ route('pedidos.update',$pedido) }}" id="pedido-form">
  @method('PUT')
  @csrf
  @include('partials/errors')

  <label>Cliente
    <select name="cliente_id" required>
      <option value="">-- selecione --</option>
      @foreach($clientes as $id => $nome)
        <option value="{{ $id }}" @selected(old('cliente_id',$pedido->cliente_id)==$id)>{{ $nome }}</option>
      @endforeach
    </select>
  </label>

  <h3>Itens</h3>
  <div id="itens">
    @foreach($pedido->itens as $k => $item)
      <div class="grid" style="align-items:end; gap:12px; margin-bottom:8px;">
        <label>Produto
          <select name="itens[{{ $k }}][produto_id]" class="produto" required>
            <option value="">-- selecione --</option>
            @foreach($produtos as $p)
              <option value="{{ $p->id }}" data-preco="{{ $p->preco }}" @selected($item->produto_id==$p->id)>{{ $p->nome }}</option>
            @endforeach
          </select>
        </label>
        <label>Qtde
          <input type="number" name="itens[{{ $k }}][quantidade]" class="quantidade" min="1" value="{{ $item->quantidade }}" required>
        </label>
        <button type="button" class="remover">Remover</button>
      </div>
    @endforeach
  </div>
  <button type="button" id="addItem">+ Adicionar item</button>

  <p><strong>Total estimado:</strong> <span id="total">R$ 0,00</span></p>
  <button type="submit">Salvar</button>
  <a href="{{ route('pedidos.show',$pedido) }}" role="button" class="secondary">Cancelar</a>
</form>

@include('pedidos._script_itens')
@endsection

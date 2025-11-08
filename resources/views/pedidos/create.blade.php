@extends('layouts.app')
@section('title','Novo Pedido')
@section('content')
<h2>Novo Pedido</h2>
<form method="POST" action="{{ route('pedidos.store') }}" id="pedido-form">
  @csrf
  @include('partials.errors')

  <label>Cliente
    <select name="cliente_id" required>
      <option value="">-- selecione --</option>
      @foreach($clientes as $id => $nome)
        <option value="{{ $id }}" @selected(old('cliente_id')==$id)>{{ $nome }}</option>
      @endforeach
    </select>
  </label>

  <h3>Itens</h3>
  <div id="itens"></div>
  <button type="button" id="addItem">+ Adicionar item</button>

  <p><strong>Total estimado:</strong> <span id="total">R$ 0,00</span></p>
  <button type="submit">Salvar Pedido</button>
  <a href="{{ route('pedidos.index') }}" role="button" class="secondary">Cancelar</a>
</form>

<template id="tpl-item">
  <div class="grid" style="align-items:end; gap:12px; margin-bottom:8px;">
    <label>Produto
      <select name="itens[IDX][produto_id]" class="produto" required>
        <option value="">-- selecione --</option>
        @foreach($produtos as $p)
          <option value="{{ $p->id }}" data-preco="{{ $p->preco }}">{{ $p->nome }}</option>
        @endforeach
      </select>
    </label>
    <label>Qtde
      <input type="number" name="itens[IDX][quantidade]" class="quantidade" min="1" value="1" required>
    </label>
    <button type="button" class="remover">Remover</button>
  </div>
</template>

<script>
(function(){
  let idx = 0;
  const itens = document.getElementById('itens');
  const tpl = document.getElementById('tpl-item').innerHTML;
  const totalEl = document.getElementById('total');

  function addItem(){ itens.insertAdjacentHTML('beforeend', tpl.replaceAll('IDX', idx++)); atualizarTotal(); }
  function atualizarTotal(){
    let total = 0;
    document.querySelectorAll('#itens .grid').forEach(row=>{
      const prod = row.querySelector('.produto');
      const q = parseInt(row.querySelector('.quantidade').value||0,10);
      const preco = parseFloat(prod.selectedOptions[0]?.dataset.preco||0);
      total += preco * q;
    });
    totalEl.textContent = total.toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
  }
  document.getElementById('addItem').addEventListener('click', addItem);
  itens.addEventListener('change', atualizarTotal);
  itens.addEventListener('input', atualizarTotal);
  itens.addEventListener('click', e=>{
    if(e.target.classList.contains('remover')){
      e.target.closest('.grid').remove(); atualizarTotal();
    }
  });
  addItem();
})();
</script>
@endsection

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
  let idx = document.querySelectorAll('#itens .grid').length;
  const itens = document.getElementById('itens');
  const template = document.getElementById('tpl-item').innerHTML;
  const totalEl = document.getElementById('total');

  function addItem(){ itens.insertAdjacentHTML('beforeend', template.replaceAll('IDX', idx++)); atualizarTotal(); }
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

  atualizarTotal();
})();
</script>

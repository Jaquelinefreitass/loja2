@csrf
@include('partials.errors')

<label>Categoria
  <select name="categoria_id" required>
    <option value="">-- selecione --</option>
    @foreach($categorias as $id => $nome)
      <option value="{{ $id }}" @selected(old('categoria_id', $produto->categoria_id ?? null) == $id)>
        {{ $nome }}
      </option>
    @endforeach
  </select>
</label>

<label>Nome
  <input type="text" name="nome" value="{{ old('nome', $produto->nome ?? '') }}" required maxlength="150">
</label>


<label>Preço
  <input type="number" step="0.01" min="0" name="preco"
         value="{{ old('preco', $produto->preco ?? '') }}" required>
</label>

<label>Estoque
  <input type="number" min="0" name="estoque"
         value="{{ old('estoque', $produto->estoque ?? 0) }}" required>
</label>

<button type="submit">Salvar</button>
<a href="{{ route('produtos.index') }}" role="button" class="secondary">Cancelar</a>

@csrf
@include('partials.errors')
<label>Nome
  <input type="text" name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" required maxlength="120">
</label>
<button type="submit">Salvar</button>
<a href="{{ route('categorias.index') }}" role="button" class="secondary">Cancelar</a>

@csrf
@include('partials.errors')

<label>Nome
  <input type="text" name="nome" value="{{ old('nome',$cliente->nome ?? '') }}" required maxlength="150">
</label>

<label>E-mail
  <input type="email" name="email" value="{{ old('email',$cliente->email ?? '') }}" required maxlength="150">
</label>

<label>Telefone
  <input type="text" name="telefone" value="{{ old('telefone',$cliente->telefone ?? '') }}">
</label>

<button type="submit">Salvar</button>
<a href="{{ route('clientes.index') }}" role="button" class="secondary">Cancelar</a>

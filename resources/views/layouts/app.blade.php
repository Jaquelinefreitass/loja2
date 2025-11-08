<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Loja')</title>
  <link href="https://unpkg.com/@picocss/pico@2/css/pico.min.css" rel="stylesheet">
  <style>.container{max-width:1100px;margin:auto;padding:24px}.error{color:#b42318;font-size:.9rem}</style>
</head>
<body>
  <nav class="container">
    <ul><li><strong>Loja</strong></li></ul>
    <ul>
      <li><a href="{{ route('produtos.index') }}">Produtos</a></li>
      <li><a href="{{ route('categorias.index') }}">Categorias</a></li>
      <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
      <li><a href="{{ route('pedidos.index') }}">Pedidos</a></li>
    </ul>
  </nav>
  <main class="container">
    @if(session('success'))<article role="alert">{{ session('success') }}</article>@endif
    @yield('content')
  </main>
</body>
</html>

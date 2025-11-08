<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ClienteController, CategoriaController, ProdutoController, PedidoController};

Route::get('/', fn() => redirect()->route('produtos.index'));

Route::resources([
  'clientes'   => ClienteController::class,
  'categorias' => CategoriaController::class,
  'produtos'   => ProdutoController::class,
  'pedidos'    => PedidoController::class,
]);

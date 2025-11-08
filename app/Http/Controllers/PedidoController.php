<?php
namespace App\Http\Controllers;

use App\Models\{Pedido, Cliente, Produto};
use App\Http\Requests\PedidoRequest;
use App\Services\PedidoService;

class PedidoController extends Controller
{
  public function __construct(private PedidoService $service) {}

  public function index(){
    $pedidos = Pedido::with('cliente')->latest()->paginate(10);
    return view('pedidos.index', compact('pedidos'));
  }
  public function create(){
    $clientes = Cliente::orderBy('nome')->pluck('nome','id');
    $produtos = Produto::orderBy('nome')->get();
    return view('pedidos.create', compact('clientes','produtos'));
  }
  public function store(PedidoRequest $request){
    $pedido = $this->service->criar($request->validated());
    return redirect()->route('pedidos.show',$pedido)->with('success',"Pedido #{$pedido->id} criado!");
  }
  public function show(Pedido $pedido){
    $pedido->load('cliente','itens.produto');
    return view('pedidos.show', compact('pedido'));
  }
  public function edit(Pedido $pedido){
    $pedido->load('itens.produto');
    $clientes = Cliente::orderBy('nome')->pluck('nome','id');
    $produtos = Produto::orderBy('nome')->get();
    return view('pedidos.edit', compact('pedido','clientes','produtos'));
  }
  public function update(PedidoRequest $request, Pedido $pedido){
    $pedido = $this->service->atualizar($pedido, $request->validated());
    return redirect()->route('pedidos.show',$pedido)->with('success',"Pedido #{$pedido->id} atualizado!");
  }
  public function destroy(Pedido $pedido){
    $this->service->deletar($pedido);
    return redirect()->route('pedidos.index')->with('success',"Pedido #{$pedido->id} excluído!");
  }
}

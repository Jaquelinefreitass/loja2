<?php
namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\ClienteRequest;
use App\Services\ClienteService;

class ClienteController extends Controller
{
  public function __construct(private ClienteService $service) {}

  public function index(){
    $clientes = Cliente::orderBy('id','desc')->paginate(10);
    return view('clientes.index', compact('clientes'));
  }
  public function create(){ return view('clientes.create'); }
  public function store(ClienteRequest $request){
    $c = $this->service->criar($request->validated());
    return redirect()->route('clientes.index')->with('success',"Cliente #{$c->id} criado!");
  }
  public function show(Cliente $cliente){ return view('clientes.show', compact('cliente')); }
  public function edit(Cliente $cliente){ return view('clientes.edit', compact('cliente')); }
  public function update(ClienteRequest $request, Cliente $cliente){
    $this->service->atualizar($cliente, $request->validated());
    return redirect()->route('clientes.index')->with('success',"Cliente #{$cliente->id} atualizado!");
  }
  public function destroy(Cliente $cliente){
    $this->service->deletar($cliente);
    return redirect()->route('clientes.index')->with('success',"Cliente #{$cliente->id} excluído!");
  }
}

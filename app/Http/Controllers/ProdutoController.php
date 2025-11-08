<?php
namespace App\Http\Controllers;

use App\Models\{Produto, Categoria};
use App\Http\Requests\ProdutoRequest;
use App\Services\ProdutoService;

class ProdutoController extends Controller
{
  public function __construct(private ProdutoService $service) {}

  public function index(){
    $produtos = Produto::with('categoria')->orderBy('id','desc')->paginate(10);
    return view('produtos.index', compact('produtos'));
  }
  public function create(){
    $categorias = Categoria::orderBy('nome')->pluck('nome','id');
    return view('produtos.create', compact('categorias'));
  }
  public function store(ProdutoRequest $request){
    $p = $this->service->criar($request->validated());
    return redirect()->route('produtos.index')->with('success',"Produto #{$p->id} criado!");
  }
  public function show(Produto $produto){
    $produto->load('categoria');
    return view('produtos.show', compact('produto'));
  }
  public function edit(Produto $produto){
    $categorias = Categoria::orderBy('nome')->pluck('nome','id');
    return view('produtos.edit', compact('produto','categorias'));
  }
  public function update(ProdutoRequest $request, Produto $produto){
    $this->service->atualizar($produto, $request->validated());
    return redirect()->route('produtos.index')->with('success',"Produto #{$produto->id} atualizado!");
  }
  public function destroy(Produto $produto){
    $this->service->deletar($produto);
    return redirect()->route('produtos.index')->with('success',"Produto #{$produto->id} excluído!");
  }
}

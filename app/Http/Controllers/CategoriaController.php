<?php
namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\CategoriaRequest;
use App\Services\CategoriaService;

class CategoriaController extends Controller
{
  public function __construct(private CategoriaService $service) {}

  public function index(){
    $categorias = Categoria::withCount('produtos')->orderBy('nome')->paginate(10);
    return view('categorias.index', compact('categorias'));
  }
  public function create(){ return view('categorias.create'); }
  public function store(CategoriaRequest $request){
    $cat = $this->service->criar($request->validated());
    return redirect()->route('categorias.index')->with('success',"Categoria #{$cat->id} criada!");
  }
  public function show(Categoria $categoria){
    $categoria->load('produtos');
    return view('categorias.show', compact('categoria'));
  }
  public function edit(Categoria $categoria){ return view('categorias.edit', compact('categoria')); }
  public function update(CategoriaRequest $request, Categoria $categoria){
    $this->service->atualizar($categoria, $request->validated());
    return redirect()->route('categorias.index')->with('success',"Categoria #{$categoria->id} atualizada!");
  }
 public function destroy(Categoria $categoria) {
    if ($categoria->produtos->count() > 0) {
        return redirect()->route('categorias.index')
                         ->with('error', 'Não é possível excluir uma categoria com produtos associados.');
    }
    
    $this->service->deletar($categoria);
    return redirect()->route('categorias.index')->with('success', "Categoria #{$categoria->id} excluída!");
}
}

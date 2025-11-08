<?php
namespace App\Services;
use App\Models\Categoria;

class CategoriaService {
  public function criar(array $d): Categoria { return Categoria::create($d); }
  public function atualizar(Categoria $m, array $d): Categoria { $m->update($d); return $m; }
  public function deletar(Categoria $m): void { $m->delete(); }
}

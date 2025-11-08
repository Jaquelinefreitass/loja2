<?php
namespace App\Services;
use App\Models\Cliente;

class ClienteService {
  public function criar(array $d): Cliente { return Cliente::create($d); }
  public function atualizar(Cliente $m, array $d): Cliente { $m->update($d); return $m; }
  public function deletar(Cliente $m): void { $m->delete(); }
}

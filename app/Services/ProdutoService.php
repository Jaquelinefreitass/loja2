<?php
namespace App\Services;
use App\Models\{Produto, PedidoItem};
use DomainException;

class ProdutoService {
  public function criar(array $d): Produto { return Produto::create($d); }
  public function atualizar(Produto $m, array $d): Produto { $m->update($d); return $m; }
  public function deletar(Produto $m): void {
    $vendido = PedidoItem::where('produto_id',$m->id)
      ->whereHas('pedido',fn($q)=>$q->where('status','pago'))->exists();
    if ($vendido) throw new DomainException('Produto não pode ser excluído: já vendido em pedido pago.');
    $m->delete();
  }
}

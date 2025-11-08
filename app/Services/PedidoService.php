<?php
namespace App\Services;

use App\Models\{Pedido, Produto};
use Illuminate\Support\Facades\DB;
use DomainException;

class PedidoService {
  public function criar(array $data): Pedido {
    return DB::transaction(function () use ($data) {
      $pedido = Pedido::create(['cliente_id'=>$data['cliente_id'],'status'=>'aberto','total'=>0]);
      $total = 0;

      foreach ($data['itens'] as $item) {
        $produto = Produto::lockForUpdate()->findOrFail($item['produto_id']);
        if ($produto->estoque < $item['quantidade']) throw new DomainException("Estoque insuficiente para {$produto->nome}");
        $produto->decrement('estoque', $item['quantidade']);
        $preco = $produto->preco; $subtotal = $preco * $item['quantidade'];
        $pedido->itens()->create([
          'produto_id'=>$produto->id,'quantidade'=>$item['quantidade'],
          'preco_unitario'=>$preco,'subtotal'=>$subtotal,
        ]);
        $total += $subtotal;
      }

      $pedido->update(['total'=>$total]);
      return $pedido->load('cliente','itens.produto');
    });
  }

  public function atualizar(Pedido $pedido, array $data): Pedido {
    return DB::transaction(function () use ($pedido,$data) {
      if (isset($data['status'])) $pedido->update(['status'=>$data['status']]);

      if (isset($data['itens'])) {
        foreach ($pedido->itens as $old) {
          Produto::whereKey($old->produto_id)->increment('estoque', $old->quantidade);
        }
        $pedido->itens()->delete();

        $total = 0;
        foreach ($data['itens'] as $item) {
          $produto = Produto::lockForUpdate()->findOrFail($item['produto_id']);
          if ($produto->estoque < $item['quantidade']) throw new DomainException("Estoque insuficiente para {$produto->nome}");
          $produto->decrement('estoque', $item['quantidade']);
          $preco = $produto->preco; $subtotal = $preco * $item['quantidade'];
          $pedido->itens()->create([
            'produto_id'=>$produto->id,'quantidade'=>$item['quantidade'],
            'preco_unitario'=>$preco,'subtotal'=>$subtotal,
          ]);
          $total += $subtotal;
        }
        $pedido->update(['total'=>$total]);
      }

      return $pedido->load('cliente','itens.produto');
    });
  }

  public function deletar(Pedido $pedido): void {
    DB::transaction(function () use ($pedido) {
      foreach ($pedido->itens as $item) {
        Produto::whereKey($item->produto_id)->increment('estoque', $item->quantidade);
      }
      $pedido->delete();
    });
  }
}

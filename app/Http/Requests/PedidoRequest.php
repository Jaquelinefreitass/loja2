<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PedidoRequest extends FormRequest
{
  public function authorize(): bool { return true; }
  protected function isCreate(): bool { return $this->isMethod('post'); }

  public function rules(): array {
    return [
      'cliente_id' => [$this->isCreate() ? 'required':'sometimes','exists:clientes,id'],
      'itens' => [$this->isCreate() ? 'required':'sometimes','array','min:1'],
      'itens.*.produto_id' => [$this->isCreate() ? 'required':'required_with:itens','exists:produtos,id'],
      'itens.*.quantidade' => [$this->isCreate() ? 'required':'required_with:itens','integer','min:1'],
      'status' => [$this->isCreate() ? 'nullable':'sometimes', Rule::in(['aberto','pago','cancelado'])],
    ];
  }

  public function attributes(): array {
    return ['cliente_id'=>'Cliente','itens'=>'Itens','itens.*.produto_id'=>'Produto','itens.*.quantidade'=>'Quantidade','status'=>'Status'];
  }
}

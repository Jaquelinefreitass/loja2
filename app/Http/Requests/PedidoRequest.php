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
            // Cliente ID - obrigatório e deve existir na tabela 'clientes'
            'cliente_id' => [$this->isCreate() ? 'required' : 'sometimes', 'exists:clientes,id'],

            // Itens - obrigatório e deve ser um array com pelo menos um item
            'itens' => [$this->isCreate() ? 'required' : 'sometimes', 'array', 'min:1'],
            
            // Para cada item, o produto e a quantidade são obrigatórios
            'itens.*.produto_id' => [$this->isCreate() ? 'required' : 'sometimes', 'exists:produtos,id'],
            'itens.*.quantidade' => [$this->isCreate() ? 'required' : 'sometimes', 'integer', 'min:1'],
            
            // Status do pedido - apenas os valores definidos
            'status' => [
                $this->isCreate() ? 'nullable' : 'sometimes',
                Rule::in(['aberto', 'pago', 'cancelado'])
            ],
        ];
    }

    // Atributos personalizados para os campos
    public function attributes(): array {
        return [
            'cliente_id' => 'Cliente',
            'itens' => 'Itens',
            'itens.*.produto_id' => 'Produto',
            'itens.*.quantidade' => 'Quantidade',
            'status' => 'Status',
        ];
    }

    // Mensagens personalizadas
    public function messages(): array {
        return [
            'itens.*.produto_id.required' => 'O produto é obrigatório para cada item.',
            'itens.*.quantidade.required' => 'A quantidade é obrigatória para cada item.',
            'itens.*.quantidade.min' => 'A quantidade deve ser pelo menos 1.',
            'status.in' => 'O status deve ser um dos seguintes: aberto, pago ou cancelado.',
        ];
    }
}

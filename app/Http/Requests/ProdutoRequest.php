<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
  public function authorize(): bool { return true; }
  protected function isCreate(): bool { return $this->isMethod('post'); }

  public function rules(): array {
    return [
      'categoria_id' => [$this->isCreate() ? 'required':'sometimes','exists:categorias,id'],
      'nome'         => [$this->isCreate() ? 'required':'sometimes','string','max:150'],
      'preco'        => [$this->isCreate() ? 'required':'sometimes','numeric','min:0'],
      'estoque'      => [$this->isCreate() ? 'required':'sometimes','integer','min:0'],
    ];
  }

  public function attributes(): array {
    return ['categoria_id'=>'Categoria','nome'=>'Nome','descricao'=>'Descrição','preco'=>'Preço','estoque'=>'Estoque'];
  }
}

<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
  public function authorize(): bool { return true; }
  protected function isCreate(): bool { return $this->isMethod('post'); }
  protected function currentId(): ?int { return optional($this->route('categoria'))->id ?? $this->route('categoria'); }

  public function rules(): array {
    $id = $this->currentId();
    return [
      'nome' => [$this->isCreate() ? 'required':'sometimes','string','max:120', Rule::unique('categorias','nome')->ignore($id)],
    ];
  }

  public function attributes(): array { return ['nome'=>'Nome']; }
}

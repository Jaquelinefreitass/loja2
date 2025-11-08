<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
  public function authorize(): bool { return true; }
  protected function isCreate(): bool { return $this->isMethod('post'); }
  protected function currentId(): ?int { return optional($this->route('cliente'))->id ?? $this->route('cliente'); }

  public function rules(): array {
    $id = $this->currentId();
    return [
      'nome' => [$this->isCreate() ? 'required' : 'sometimes','string','min:3','max:150'],
      'email'=> [$this->isCreate() ? 'required' : 'sometimes','email','max:150', Rule::unique('clientes','email')->ignore($id)],
      'telefone' => [$this->isCreate() ? 'nullable':'sometimes','string','max:30'],
    ];
  }

  public function attributes(): array { return ['nome'=>'Nome','email'=>'E-mail','telefone'=>'Telefone']; }
}

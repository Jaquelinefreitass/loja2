<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function isCreate(): bool { return $this->isMethod('post'); }

    protected function currentId(): ?int
    {
        // Pegando o ID da categoria diretamente da rota (ajuste para a rota da categoria)
        return $this->route('categoria') ? (int) $this->route('categoria') : null;
    }

    public function rules(): array {
        $id = $this->currentId(); // Acesso ao ID da categoria

        return [
            'nome' => [
                $this->isCreate() ? 'required' : 'sometimes',
                'string',
                'max:120',
                Rule::unique('categorias', 'nome')->ignore($id) // Ignorar o nome da categoria atual na edição
            ],
        ];
    }

    public function attributes(): array {
        return ['nome' => 'Nome']; // Definindo o nome do campo para a exibição de erros
    }
}

<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function isCreate(): bool { return $this->isMethod('post'); }

    /** Normaliza os dados antes da validação */
    protected function prepareForValidation(): void
    {
        // Se preço tiver vírgula, substitui por ponto
        if ($this->has('preco')) {
            $this->merge(['preco' => str_replace(',', '.', $this->input('preco'))]);
        }

        // Se o nome contiver espaços extras, remove
        if ($this->has('nome')) {
            $nome = preg_replace('/\s+/', ' ', trim((string) $this->input('nome')));
            $this->merge(['nome' => $nome]);
        }
    }

    public function rules(): array {
        return [
            'categoria_id' => [$this->isCreate() ? 'required' : 'sometimes', 'exists:categorias,id'],
            'nome' => [
                $this->isCreate() ? 'required' : 'sometimes',
                'string', 
                'min:3',  // Nome precisa de no mínimo 3 caracteres
                'max:150',
                'regex:/^\p{L}{2,}(?:\s+\p{L}{2,})+$/u',  // Nome com pelo menos 2 palavras
            ],
            'preco' => [
                $this->isCreate() ? 'required' : 'sometimes',
                'numeric',
                'min:0',
            ],
            'estoque' => [
                $this->isCreate() ? 'required' : 'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }

    public function attributes(): array {
        return [
            'categoria_id' => 'Categoria',
            'nome' => 'Nome',
            'preco' => 'Preço',
            'estoque' => 'Estoque',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.regex' => 'O nome do produto deve ser composto por pelo menos nome e sobrenome (ou mais palavras).',
            'preco.numeric' => 'O preço deve ser um número válido.',
        ];
    }
}

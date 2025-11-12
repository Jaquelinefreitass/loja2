<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    /** Normaliza antes de validar */
    protected function prepareForValidation(): void
    {
        // tira espaços duplicados do nome
        if ($this->has('nome')) {
            $nome = preg_replace('/\s+/', ' ', trim((string) $this->input('nome')));
            $this->merge(['nome' => $nome]);
        }

        // telefone: deixa só dígitos
        if ($this->has('telefone')) {
            $tel = preg_replace('/\D+/', '', (string) $this->input('telefone'));
            $this->merge(['telefone' => $tel]);
        }
    }

    protected function isCreate(): bool { return $this->isMethod('post'); }
    protected function currentId(): ?int { return optional($this->route('cliente'))->id ?? $this->route('cliente'); }

    public function rules(): array
    {
        $id = $this->currentId();

        return [
            // bail = para na 1ª falha (mensagem mais limpa)
            'nome' => ['bail',
                $this->isCreate() ? 'required' : 'sometimes',
                'string', 'min:3', 'max:150',
                // nome completo: pelo menos 2 palavras com 2+ letras (suporta acentos)
                'regex:/^\p{L}{2,}(?:\s+\p{L}{2,})+$/u',
            ],

            'email' => ['bail',
                $this->isCreate() ? 'required' : 'sometimes',
                'email','max:150',
                Rule::unique('clientes','email')->ignore($id),
            ],

            // telefone BR opcional, mas se vier precisa ter 10 ou 11 dígitos (ex: 11987654321)
            'telefone' => ['bail',
                $this->isCreate() ? 'nullable' : 'sometimes',
                'digits_between:10,11',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'Nome',
            'email' => 'E-mail',
            'telefone' => 'Telefone',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.regex' => 'Informe o nome completo (pelo menos nome e sobrenome).',
            'telefone.digits_between' => 'Telefone deve ter DDD + número (10 ou 11 dígitos).',
        ];
    }
}

<?php

declare(strict_types=1);

namespace Src\App\Http\Requests;

use Src\Core\Request;

// TODO: adapte as regras e mensagens para o seu domínio
class ClienteRequest extends Request
{
    public function rules(): array
    {
        return [
            'id'        => ['nullable', 'string'],
            'nome'      => ['required', 'string', 'min:3', 'max:150'],
            'tipo'      => ['nullable', 'string', 'max:500'],
            'cpf_cnpj'  => ['nullable', 'string', 'max:18',
            'regex:/^(\d{3}\.?\d{3}\.?\d{3}-?\d{2}|\d{2}\.?\d{3}\.?\d{3}\/?\d{4}-?\d{2})$/',], 
            'telefone'  => ['nullable', 'string', 'max:15',
            'regex:/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/',], 
            'version'   => ['nullable', 'integer'],
            'status'    => ['nullable', 'integer', 'in:0,1'],        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'   => 'O título é obrigatório.',
            'nome.string'     => 'O título deve ser um texto.',
            'nome.min'        => 'O título deve ter pelo menos 3 caracteres.',
            'nome.max'        => 'O título não pode exceder 150 caracteres.',
            'tipo.max'        => 'A descrição não pode exceder 500 caracteres.',

            'status.required' => 'O campo status é obrigatório.',
            'status.in'       => 'O campo status deve ser "ativo" ou "inativo".',

            'cpf_cnpj.max' => 'O CPF/CNPJ deve ter no máximo 18 caracteres.',
            'telefone.max' => 'O telefone deve ter no máximo 15 caracteres.',
        ];
    }
}

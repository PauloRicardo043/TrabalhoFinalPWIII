<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table         = 'produtos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nome', 'preco', 'foto', 'categoria', 'estoque', 'estoque_limite', 'disponivel'];

    protected $useTimestamps = true;

    protected $validationRules = [
        'nome'  => 'required|min_length[2]|max_length[100]',
        'preco' => 'required|decimal|greater_than[0]',
        'categoria' => 'required|in_list[Lanches,Bebidas]',
        'disponivel' => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'nome' => [
            'required'   => 'O nome do produto e obrigatorio.',
            'min_length' => 'O nome deve ter pelo menos 2 caracteres.',
            'max_length' => 'O nome deve ter no maximo 100 caracteres.',
        ],
        'preco' => [
            'required'      => 'O preco e obrigatorio.',
            'decimal'       => 'Informe um preco valido (ex: 12.50).',
            'greater_than'  => 'O preco deve ser maior que zero.',
        ],
        'categoria' => [
            'required' => 'A categoria e obrigatoria.',
            'in_list'  => 'Selecione uma categoria valida.',
        ],
        'disponivel' => [
            'required' => 'A quantidade disponível é obrigatória.',
            'integer'  => 'Informe um número inteiro para a quantidade disponível.',
            'greater_than_equal_to' => 'A quantidade disponível não pode ser negativa.',
        ],
    ];
}

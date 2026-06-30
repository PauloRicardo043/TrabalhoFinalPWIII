<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table = 'produtos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nome',
        'preco',
        'foto',
        'categoria',
        'tipo',
        'disponivel',
        'promocao',
        'estoque',
        'estoque_limite'
    ];

    protected $useTimestamps = true;

    public function buscarProduto($idProduto)
    {
        return $this->find($idProduto);
    }
}
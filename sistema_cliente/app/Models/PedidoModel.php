<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'status',
        'numero_totem'
    ];

    protected $useTimestamps = true;

    public function buscarPedido($idPedido)
    {
        return $this->find($idPedido);
    }
}
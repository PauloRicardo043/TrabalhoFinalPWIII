<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table            = 'pedidos';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['status'];

    // Dates
    protected $useTimestamps = true;
    protected $useSoftDeletes   = true;
}

 

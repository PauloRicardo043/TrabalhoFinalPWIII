<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'status'
    ];

    protected $useTimestamps = true;

    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function listarPedidosCards()
    {
        return $this
            ->select('
                pedidos.id,
                pedidos.status,
                pedidos.created_at,
                pedidos.updated_at,
                COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total,
                COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens
            ', false)
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->groupBy('pedidos.id')
            ->groupBy('pedidos.status')
            ->groupBy('pedidos.created_at')
            ->groupBy('pedidos.updated_at')
            ->orderBy('pedidos.id', 'DESC')
            ->findAll();
    }

    public function buscarPedidoComTotal($idPedido)
    {
        return $this
            ->select('
                pedidos.id,
                pedidos.status,
                pedidos.created_at,
                pedidos.updated_at,
                COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total,
                COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens
            ', false)
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->where('pedidos.id', $idPedido)
            ->groupBy('pedidos.id')
            ->groupBy('pedidos.status')
            ->groupBy('pedidos.created_at')
            ->groupBy('pedidos.updated_at')
            ->first();
    }

    public function cancelarPedido($idPedido)
    {
        return $this->update($idPedido, [
            'status' => 'cancelado'
        ]);
    }

    public function finalizarPedido($idPedido)
    {
        return $this->update($idPedido, [
            'status' => 'finalizado'
        ]);
    }
}
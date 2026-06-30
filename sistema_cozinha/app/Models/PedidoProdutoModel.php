<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoProdutoModel extends Model
{
    protected $table = 'pedido_produtos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_pedido',
        'id_produto',
        'quantidade',
        'preco_unitario'
    ];

    protected $useTimestamps = true;

    public function buscarItensDoPedido($idPedido)
    {
        return $this
            ->select('
                pedido_produtos.id,
                pedido_produtos.id_pedido,
                pedido_produtos.id_produto,
                pedido_produtos.quantidade,
                pedido_produtos.preco_unitario,
                produtos.nome AS nome_produto,
                produtos.foto AS foto_produto,
                produtos.categoria AS categoria_produto,
                produtos.tipo AS tipo_produto,
                (pedido_produtos.quantidade * pedido_produtos.preco_unitario) AS subtotal
            ', false)
            ->join('produtos', 'produtos.id = pedido_produtos.id_produto')
            ->where('pedido_produtos.id_pedido', $idPedido)
            ->findAll();
    }
}
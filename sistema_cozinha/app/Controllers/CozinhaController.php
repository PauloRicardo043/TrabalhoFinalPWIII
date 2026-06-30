<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;

class CozinhaController extends BaseController
{
    public function pedidos()
    {
        $db = \Config\Database::connect();

        $pedidos = $db->table('pedidos')
            ->select('pedidos.id')
            ->select('pedidos.status')
            ->select('pedidos.numero_totem')
            ->select('pedidos.created_at')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens', false)
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total', false)
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->groupBy('pedidos.id')
            ->groupBy('pedidos.status')
            ->groupBy('pedidos.numero_totem')
            ->groupBy('pedidos.created_at')
            ->orderBy('pedidos.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('pages/cozinha/pedidos', [
            'pedidos' => $pedidos
        ]);
    }

    public function detalhes($idPedido)
    {
        $db = \Config\Database::connect();
        $pedidoProdutoModel = new PedidoProdutoModel();

        $pedido = $db->table('pedidos')
            ->select('pedidos.id')
            ->select('pedidos.status')
            ->select('pedidos.numero_totem')
            ->select('pedidos.created_at')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens', false)
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total', false)
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->where('pedidos.id', $idPedido)
            ->groupBy('pedidos.id')
            ->groupBy('pedidos.status')
            ->groupBy('pedidos.numero_totem')
            ->groupBy('pedidos.created_at')
            ->get()
            ->getRowArray();

        if (!$pedido) {
            return redirect()
                ->to(site_url('cozinha/pedidos'))
                ->with('erro', 'Pedido não encontrado.');
        }

        $itens = $pedidoProdutoModel->buscarItensDoPedido($idPedido);

        return view('pages/cozinha/detalhes', [
            'pedido' => $pedido,
            'itens' => $itens
        ]);
    }

    public function alterarStatus($idPedido, $status)
    {
        $statusPermitidos = [
            'recebido',
            'em_preparo',
            'cancelado',
            'finalizado'
        ];

        if (!in_array($status, $statusPermitidos, true)) {
            return redirect()
                ->back()
                ->with('erro', 'Status inválido.');
        }

        $pedidoModel = new PedidoModel();

        $pedido = $pedidoModel->find($idPedido);

        if (!$pedido) {
            return redirect()
                ->back()
                ->with('erro', 'Pedido não encontrado.');
        }

        $pedidoModel->update($idPedido, [
            'status' => $status
        ]);

        return redirect()
            ->back()
            ->with('sucesso', 'Status do pedido atualizado.');
    }

    public function cancelar($idPedido)
    {
        return $this->alterarStatus($idPedido, 'cancelado');
    }

    public function finalizar($idPedido)
    {
        return $this->alterarStatus($idPedido, 'finalizado');
    }
}
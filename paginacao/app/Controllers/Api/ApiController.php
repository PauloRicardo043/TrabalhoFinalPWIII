<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\ProdutoModel;

class ApiController extends BaseController
{
    use ResponseTrait;

    public function api_status()
    {
        return $this->respond([
            'status' => true,
            'message' => 'API funcionando.'
        ], 200);
    }

    public function get_produtos()
    {
        $produtosModel = new ProdutoModel();

        $listaProdutos = $produtosModel
            ->where('disponivel >', 0)
            ->orderBy('nome', 'ASC')
            ->findAll();

        return $this->respond([
            'status' => true,
            'produtos' => $listaProdutos
        ], 200);
    }

    public function checkout()
    {
        $dados = $this->request->getJSON(true);

        if (!$dados) {
            return $this->respond([
                'status' => false,
                'message' => 'JSON inválido.'
            ], 400);
        }

        if (!isset($dados['produtos']) || empty($dados['produtos'])) {
            return $this->respond([
                'status' => false,
                'message' => 'O pedido precisa ter pelo menos um produto.'
            ], 400);
        }

        $numeroTotem = (int) ($dados['numero_totem'] ?? 0);

        if ($numeroTotem <= 0) {
            return $this->respond([
                'status' => false,
                'message' => 'Totem não identificado.'
            ], 400);
        }

        $pedidoModel = new PedidoModel();
        $pedidoProdutoModel = new PedidoProdutoModel();

        $db = \Config\Database::connect();

        $db->transStart();

        $idPedido = $pedidoModel->insert([
            'status' => 'recebido',
            'numero_totem' => $numeroTotem,
        ]);

        if (!$idPedido) {
            $db->transRollback();

            return $this->respond([
                'status' => false,
                'message' => 'Erro ao criar pedido.'
            ], 500);
        }

        foreach ($dados['produtos'] as $produto) {
            if (
                !isset($produto['id_produto']) ||
                !isset($produto['quantidade']) ||
                !isset($produto['preco_unitario'])
            ) {
                $db->transRollback();

                return $this->respond([
                    'status' => false,
                    'message' => 'Produto inválido no pedido.'
                ], 400);
            }

            $pedidoProdutoModel->insert([
                'id_pedido' => $idPedido,
                'id_produto' => (int) $produto['id_produto'],
                'quantidade' => (int) $produto['quantidade'],
                'preco_unitario' => (float) $produto['preco_unitario'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->respond([
                'status' => false,
                'message' => 'Erro ao cadastrar pedido.'
            ], 500);
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Pedido cadastrado com sucesso.',
            'id_pedido' => $idPedido,
            'numero_totem' => $numeroTotem,
        ]);
    }

    public function get_pedido($idPedido)
    {
        $pedidoModel = new PedidoModel();
        $pedidoProdutoModel = new PedidoProdutoModel();

        $pedido = $pedidoModel->find($idPedido);

        if (!$pedido) {
            return $this->respond([
                'status' => false,
                'message' => 'Pedido não encontrado.'
            ], 404);
        }

        $itens = $pedidoProdutoModel
            ->select('
                pedido_produtos.id,
                pedido_produtos.id_pedido,
                pedido_produtos.id_produto,
                pedido_produtos.quantidade,
                pedido_produtos.preco_unitario,
                produtos.nome AS nome_produto
            ')
            ->join('produtos', 'produtos.id = pedido_produtos.id_produto', 'left')
            ->where('pedido_produtos.id_pedido', $idPedido)
            ->findAll();

        return $this->respond([
            'status' => true,
            'pedido' => $pedido,
            'itens' => $itens
        ], 200);
    }
}
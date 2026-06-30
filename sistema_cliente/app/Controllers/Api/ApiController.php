<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProdutoModel;
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\TotemModel;
use CodeIgniter\API\ResponseTrait;

class ApiController extends BaseController
{
    use ResponseTrait;

    private function chaveValida()
    {
        $apiKeyConfig = env('API_KEY');

        if (empty($apiKeyConfig)) {
            return true;
        }

        $apiKeyRecebida = $this->request->getHeaderLine('apiKey');

        return $apiKeyRecebida === $apiKeyConfig;
    }

    public function api_status()
    {
        return $this->respond([
            'status' => true,
            'message' => 'API do sistema cliente funcionando.'
        ], 200);
    }

    public function get_produtos()
    {
        $produtoModel = new ProdutoModel();

        $produtos = $produtoModel
            ->orderBy('nome', 'ASC')
            ->findAll();

        return $this->respond([
            'status' => true,
            'produtos' => $produtos
        ], 200);
    }

    public function checkout()
    {
        if (!$this->chaveValida()) {
            return $this->respond([
                'status' => false,
                'message' => 'Chave da API inválida.'
            ], 401);
        }

        $dados = $this->request->getJSON(true);

        if (!$dados) {
            return $this->respond([
                'status' => false,
                'message' => 'JSON inválido.'
            ], 400);
        }

        if (empty($dados['produtos']) || !is_array($dados['produtos'])) {
            return $this->respond([
                'status' => false,
                'message' => 'Nenhum produto foi enviado para o pedido.'
            ], 400);
        }

        $numeroTotem = (int) ($dados['numero_totem'] ?? 0);

        if ($numeroTotem <= 0) {
            return $this->respond([
                'status' => false,
                'message' => 'Totem não identificado.'
            ], 400);
        }

        $totemModel = new TotemModel();

        $totem = $totemModel
            ->where('numero', $numeroTotem)
            ->where('ativo', 1)
            ->first();

        if (!$totem) {
            return $this->respond([
                'status' => false,
                'message' => 'Totem inválido ou inativo.'
            ], 400);
        }

        $produtoModel = new ProdutoModel();
        $pedidoModel = new PedidoModel();
        $pedidoProdutoModel = new PedidoProdutoModel();

        $itensPreparados = [];
        $valorTotal = 0;

        foreach ($dados['produtos'] as $item) {
            $idProduto = isset($item['id_produto']) ? (int) $item['id_produto'] : 0;
            $quantidade = isset($item['quantidade']) ? (int) $item['quantidade'] : 0;

            if ($idProduto <= 0 || $quantidade <= 0) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Produto ou quantidade inválida.'
                ], 400);
            }

            $produto = $produtoModel->find($idProduto);

            if (!$produto) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Produto não encontrado: ' . $idProduto
                ], 404);
            }

            $estoqueAtual = (int) ($produto['disponivel'] ?? $produto['estoque'] ?? 0);

            if ($estoqueAtual < $quantidade) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Produto indisponível em estoque: ' . ($produto['nome'] ?? 'produto')
                ], 400);
            }

            $precoUnitario = (float) ($produto['preco'] ?? 0);

            if (!empty($produto['promocao']) && (float) $produto['promocao'] > 0) {
                $precoUnitario = (float) $produto['promocao'];
            }

            $subtotal = $precoUnitario * $quantidade;
            $valorTotal += $subtotal;

            $itensPreparados[] = [
                'id_produto' => (int) $produto['id'],
                'quantidade' => $quantidade,
                'preco_unitario' => $precoUnitario
            ];
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $idPedido = $pedidoModel->insert([
                'status' => 'recebido',
                'numero_totem' => $numeroTotem
            ]);

            if (!$idPedido) {
                $db->transRollback();

                return $this->respond([
                    'status' => false,
                    'message' => 'Erro ao criar o pedido.'
                ], 500);
            }

            foreach ($itensPreparados as $itemPreparado) {
                $produto = $produtoModel->find($itemPreparado['id_produto']);

                if (!$produto) {
                    $db->transRollback();

                    return $this->respond([
                        'status' => false,
                        'message' => 'Produto não encontrado ao finalizar o pedido.'
                    ], 404);
                }

                $estoqueAtual = (int) ($produto['disponivel'] ?? $produto['estoque'] ?? 0);
                $novaQuantidade = $estoqueAtual - $itemPreparado['quantidade'];

                $produtoModel->update($itemPreparado['id_produto'], [
                    'disponivel' => $novaQuantidade,
                    'estoque' => $novaQuantidade,
                ]);

                $db->table('estoques')->insert([
                    'id_produto' => $itemPreparado['id_produto'],
                    'quantidade' => $itemPreparado['quantidade'],
                    'fornecedor' => 'Sistema Cliente',
                    'observacao' => 'Venda via pedido #' . $idPedido,
                    'tipo' => 'saida',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                $pedidoProdutoModel->insert([
                    'id_pedido' => $idPedido,
                    'id_produto' => $itemPreparado['id_produto'],
                    'quantidade' => $itemPreparado['quantidade'],
                    'preco_unitario' => $itemPreparado['preco_unitario']
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->respond([
                    'status' => false,
                    'message' => 'Erro ao salvar o pedido.'
                ], 500);
            }

            $db->transCommit();

            return $this->respondCreated([
                'status' => true,
                'message' => 'Pedido cadastrado com sucesso.',
                'id_pedido' => $idPedido,
                'numero_totem' => $numeroTotem,
                'valor_total' => $valorTotal
            ]);

        } catch (\Throwable $erro) {
            $db->transRollback();

            return $this->respond([
                'status' => false,
                'message' => 'Erro interno ao cadastrar pedido.',
                'erro' => $erro->getMessage()
            ], 500);
        }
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
                produtos.nome,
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

    public function listar_totens()
    {
        $totemModel = new TotemModel();

        $totens = $totemModel
            ->orderBy('numero', 'ASC')
            ->findAll();

        return $this->respond([
            'status' => true,
            'totens' => $totens
        ], 200);
    }

    public function adicionar_totem()
    {
        $totemModel = new TotemModel();

        $dados = $this->request->getJSON(true) ?? [];
        $numeroTotem = isset($dados['numero_totem']) ? (int) $dados['numero_totem'] : 0;

        if ($numeroTotem > 0) {
            $totem = $totemModel->where('numero', $numeroTotem)->first();

            if (!$totem) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Totem não encontrado.'
                ], 404);
            }

            return $this->respond([
                'status' => true,
                'message' => 'Totem selecionado com sucesso.',
                'totem' => [
                    'id' => $totem['id'],
                    'numero' => $totem['numero'],
                    'ativo' => 1,
                ]
            ]);
        }

        $ultimoTotem = $totemModel
            ->selectMax('numero', 'ultimo_numero')
            ->first();

        $proximoNumero = (int) ($ultimoTotem['ultimo_numero'] ?? 0);

        if ($proximoNumero < 12) {
            $proximoNumero = 12;
        }

        $proximoNumero++;

        $idTotem = $totemModel->insert([
            'numero' => $proximoNumero,
            'ativo' => 1
        ]);

        if (!$idTotem) {
            return $this->respond([
                'status' => false,
                'message' => 'Não foi possível adicionar o totem.'
            ], 500);
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Totem adicionado com sucesso.',
            'totem' => [
                'id' => $idTotem,
                'numero' => $proximoNumero,
                'ativo' => 1
            ]
        ]);
    }
}
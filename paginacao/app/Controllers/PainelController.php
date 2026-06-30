<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use App\Models\PedidoModel;

class PainelController extends BaseController
{
    public function consumo()
    {
        $request = $this->request;
        $db = \Config\Database::connect();

        $busca = $request->getGet('busca') ?? '';
        $categoria = $request->getGet('categoria') ?? '';
        $dataInicial = $request->getGet('data_inicial') ?? '';
        $dataFinal = $request->getGet('data_final') ?? '';
        $periodo = $request->getGet('periodo') ?? '';
        $porPagina = (int) ($request->getGet('por_pagina') ?? 10);

        if (!in_array($porPagina, [5, 10, 25, 50], true)) {
            $porPagina = 10;
        }

        if ($periodo === '7dias') {
            $dataInicial = date('Y-m-d', strtotime('-7 days'));
            $dataFinal = date('Y-m-d');
        }

        if ($periodo === 'sempre') {
            $dataInicial = '';
            $dataFinal = '';
        }

        $produtoModel = new ProdutoModel();

        $joinEstoque = "estoques.id_produto = produtos.id AND estoques.tipo = 'saida'";

        if (!empty($dataInicial)) {
            $joinEstoque .= " AND DATE(estoques.created_at) >= " . $db->escape($dataInicial);
        }

        if (!empty($dataFinal)) {
            $joinEstoque .= " AND DATE(estoques.created_at) <= " . $db->escape($dataFinal);
        }

        $produtoModel
            ->select('produtos.*')
            ->select('COALESCE(SUM(estoques.quantidade), 0) AS quantidade_consumida', false)
            ->join('estoques', $joinEstoque, 'left')
            ->groupBy('produtos.id')
            ->orderBy('produtos.nome', 'ASC');

        if (!empty($busca)) {
            $produtoModel->groupStart()
                ->like('produtos.nome', $busca)
                ->orLike('produtos.categoria', $busca)
                ->groupEnd();
        }

        if (!empty($categoria)) {
            $produtoModel->where('produtos.categoria', $categoria);
        }

        $produtos = $produtoModel->paginate($porPagina);
        $pager = $produtoModel->pager;

        $categorias = $db->table('produtos')
            ->select('categoria')
            ->where('categoria IS NOT NULL')
            ->where('categoria !=', '')
            ->groupBy('categoria')
            ->orderBy('categoria', 'ASC')
            ->get()
            ->getResultArray();

        return view('pages/paineis/consumo', [
            'produtos' => $produtos,
            'pager' => $pager,
            'categorias' => $categorias,

            'busca' => $busca,
            'categoria' => $categoria,
            'dataInicial' => $dataInicial,
            'dataFinal' => $dataFinal,
            'periodo' => $periodo,
            'porPagina' => $porPagina,
        ]);
    }

    public function vendas()
    {
        $request = $this->request;
        $db = \Config\Database::connect();

        $dataInicial = $request->getGet('data_inicial') ?? '';
        $dataFinal = $request->getGet('data_final') ?? '';
        $periodo = $request->getGet('periodo') ?? '';
        $porPagina = (int) ($request->getGet('por_pagina') ?? 10);

        if (!in_array($porPagina, [5, 10, 25, 50], true)) {
            $porPagina = 10;
        }

        if ($periodo === '7dias') {
            $dataInicial = date('Y-m-d', strtotime('-7 days'));
            $dataFinal = date('Y-m-d');
        }

        if ($periodo === '30dias') {
            $dataInicial = date('Y-m-d', strtotime('-30 days'));
            $dataFinal = date('Y-m-d');
        }

        if ($periodo === 'sempre') {
            $dataInicial = '';
            $dataFinal = '';
        }

        if (empty($periodo) && empty($dataInicial) && empty($dataFinal)) {
            $periodo = '7dias';
            $dataInicial = date('Y-m-d', strtotime('-7 days'));
            $dataFinal = date('Y-m-d');
        }

        /*
         * Lista de pedidos
         */
        $pedidoModel = new PedidoModel();

        $pedidoModel
            ->select('pedidos.id')
            ->select('pedidos.status')
            ->select('pedidos.numero_totem')
            ->select('pedidos.created_at')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens', false)
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total', false)
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->groupBy('pedidos.id')
            ->orderBy('pedidos.created_at', 'DESC');

        $this->aplicarFiltroDataPedidos($pedidoModel, $dataInicial, $dataFinal);

        $pedidos = $pedidoModel->paginate($porPagina);
        $pager = $pedidoModel->pager;

        /*
         * Resumo geral de vendas
         * Cancelados não entram no faturamento.
         */
        $builderResumo = $db->table('pedidos');

        $builderResumo
            ->select('COUNT(DISTINCT pedidos.id) AS total_pedidos')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens')
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS total_vendas')
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->where('pedidos.status !=', 'cancelado');

        $this->aplicarFiltroDataPedidos($builderResumo, $dataInicial, $dataFinal);

        $resumoBanco = $builderResumo->get()->getRowArray();

        $totalPedidos = (int) ($resumoBanco['total_pedidos'] ?? 0);
        $totalVendas = (float) ($resumoBanco['total_vendas'] ?? 0);
        $totalItens = (int) ($resumoBanco['total_itens'] ?? 0);

        $resumo = [
            'total_pedidos' => $totalPedidos,
            'total_vendas' => $totalVendas,
            'total_itens' => $totalItens,
            'ticket_medio' => $totalPedidos > 0 ? $totalVendas / $totalPedidos : 0,
        ];

        /*
         * Gráfico de vendas por dia
         */
        $builderGrafico = $db->table('pedidos');

        $builderGrafico
            ->select('DATE(pedidos.created_at) AS data_venda')
            ->select('COUNT(DISTINCT pedidos.id) AS total_pedidos')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens')
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total')
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->where('pedidos.status !=', 'cancelado')
            ->groupBy('DATE(pedidos.created_at)')
            ->orderBy('data_venda', 'ASC');

        $this->aplicarFiltroDataPedidos($builderGrafico, $dataInicial, $dataFinal);

        $graficoVendas = $builderGrafico->get()->getResultArray();

        /*
         * Gráfico de vendas por totem
         * Compatível com o mesmo filtro de datas.
         */
        $builderTotens = $db->table('pedidos');

        $builderTotens
            ->select('pedidos.numero_totem')
            ->select('COUNT(DISTINCT pedidos.id) AS total_pedidos')
            ->select('COALESCE(SUM(pedido_produtos.quantidade), 0) AS total_itens')
            ->select('COALESCE(SUM(pedido_produtos.quantidade * pedido_produtos.preco_unitario), 0) AS valor_total')
            ->join('pedido_produtos', 'pedido_produtos.id_pedido = pedidos.id', 'left')
            ->where('pedidos.status !=', 'cancelado')
            ->where('pedidos.numero_totem IS NOT NULL', null, false)
            ->where('pedidos.numero_totem >', 0)
            ->groupBy('pedidos.numero_totem')
            ->orderBy('pedidos.numero_totem', 'ASC');

        $this->aplicarFiltroDataPedidos($builderTotens, $dataInicial, $dataFinal);

        $vendasPorTotem = $builderTotens->get()->getResultArray();

        return view('pages/paineis/vendas', [
            'pedidos' => $pedidos,
            'pager' => $pager,

            'resumo' => $resumo,
            'graficoVendas' => $graficoVendas,
            'vendasPorTotem' => $vendasPorTotem,

            'dataInicial' => $dataInicial,
            'dataFinal' => $dataFinal,
            'periodo' => $periodo,
            'porPagina' => $porPagina,
        ]);
    }

    private function aplicarFiltroDataPedidos($builder, $dataInicial, $dataFinal)
    {
        if (!empty($dataInicial)) {
            $builder->where('DATE(pedidos.created_at) >=', $dataInicial);
        }

        if (!empty($dataFinal)) {
            $builder->where('DATE(pedidos.created_at) <=', $dataFinal);
        }

        return $builder;
    }
}
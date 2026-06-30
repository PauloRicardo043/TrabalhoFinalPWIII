<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>
Painel de Vendas
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Painel de Vendas</h1>
            <p class="text-muted mb-0">
                Acompanhe o faturamento, pedidos e desempenho por totem.
            </p>
        </div>
    </div>

    <form method="get" action="<?= site_url('admin/vendas') ?>" class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Data inicial</label>
                    <input
                        type="date"
                        name="data_inicial"
                        class="form-control"
                        value="<?= esc($dataInicial ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Data final</label>
                    <input
                        type="date"
                        name="data_final"
                        class="form-control"
                        value="<?= esc($dataFinal ?? '') ?>"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Por página</label>
                    <select name="por_pagina" class="form-select">
                        <?php foreach ([5, 10, 25, 50] as $opcao): ?>
                            <option
                                value="<?= $opcao ?>"
                                <?= (int) ($porPagina ?? 10) === $opcao ? 'selected' : '' ?>
                            >
                                <?= $opcao ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>

                    <a href="<?= site_url('admin/vendas') ?>?periodo=7dias" class="btn btn-outline-primary">
                        Últimos 7 dias
                    </a>

                    <a href="<?= site_url('admin/vendas') ?>?periodo=30dias" class="btn btn-outline-primary">
                        Últimos 30 dias
                    </a>

                    <a href="<?= site_url('admin/vendas') ?>?periodo=sempre" class="btn btn-outline-secondary">
                        Desde sempre
                    </a>
                </div>

            </div>
        </div>
    </form>

    <section class="cards-resumo mb-4">

        <div class="card-resumo">
            <span>Total de pedidos</span>
            <strong><?= esc($resumo['total_pedidos'] ?? 0) ?></strong>
        </div>

        <div class="card-resumo">
            <span>Total vendido</span>
            <strong>
                R$ <?= number_format((float) ($resumo['total_vendas'] ?? 0), 2, ',', '.') ?>
            </strong>
        </div>

        <div class="card-resumo">
            <span>Itens vendidos</span>
            <strong><?= esc($resumo['total_itens'] ?? 0) ?></strong>
        </div>

        <div class="card-resumo">
            <span>Ticket médio</span>
            <strong>
                R$ <?= number_format((float) ($resumo['ticket_medio'] ?? 0), 2, ',', '.') ?>
            </strong>
        </div>

    </section>

    <section class="painel-grafico-card mb-4">
    <div class="painel-grafico-cabecalho">
        <h2>Vendas por dia</h2>
        <p>Valores calculados conforme o período filtrado.</p>
    </div>

    <?php if (empty($graficoVendas)): ?>

        <div class="alert alert-light border mb-0">
            Nenhuma venda encontrada neste período.
        </div>

    <?php else: ?>

        <?php
            $maiorValorGrafico = 0;
            $alturaMaximaGrafico = 180;

            foreach ($graficoVendas as $linha) {
                $valorLinha = (float) ($linha['valor_total'] ?? 0);

                if ($valorLinha > $maiorValorGrafico) {
                    $maiorValorGrafico = $valorLinha;
                }
            }

            if ($maiorValorGrafico <= 0) {
                $maiorValorGrafico = 1;
            }
        ?>

        <div class="grafico-colunas">

            <?php foreach ($graficoVendas as $linha): ?>

                <?php
                    $dataVenda = $linha['data_venda'] ?? '';
                    $totalPedidosDia = (int) ($linha['total_pedidos'] ?? 0);
                    $valorTotalDia = (float) ($linha['valor_total'] ?? 0);

                    $alturaBarra = ($valorTotalDia / $maiorValorGrafico) * $alturaMaximaGrafico;

                    if ($alturaBarra < 12 && $valorTotalDia > 0) {
                        $alturaBarra = 12;
                    }
                ?>

                <div class="grafico-coluna-item">
                    <div class="grafico-coluna-valor">
                        R$ <?= number_format($valorTotalDia, 2, ',', '.') ?>
                    </div>

                    <div class="grafico-coluna-area">
                        <div
                            class="grafico-coluna-barra"
                            style="height: <?= esc($alturaBarra) ?>px;"
                        ></div>
                    </div>

                    <div class="grafico-coluna-label">
                        <?= !empty($dataVenda) ? date('d/m', strtotime($dataVenda)) : '-' ?>
                    </div>

                    <div class="grafico-coluna-sub">
                        <?= esc($totalPedidosDia) ?> pedido(s)
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>
</section>

<section class="painel-grafico-card mb-4">
    <div class="painel-grafico-cabecalho">
        <h2>Pedidos por Totem</h2>
        <p>Quantidade de pedidos recebidos por cada totem dentro do período filtrado.</p>
    </div>

    <?php if (empty($vendasPorTotem)): ?>

        <div class="alert alert-light border mb-0">
            Nenhum pedido com totem identificado neste período.
        </div>

    <?php else: ?>

        <?php
            $maiorQuantidadeTotem = 0;
            $alturaMaximaTotem = 180;

            foreach ($vendasPorTotem as $totem) {
                $quantidadePedidos = (int) ($totem['total_pedidos'] ?? 0);

                if ($quantidadePedidos > $maiorQuantidadeTotem) {
                    $maiorQuantidadeTotem = $quantidadePedidos;
                }
            }

            if ($maiorQuantidadeTotem <= 0) {
                $maiorQuantidadeTotem = 1;
            }
        ?>

        <div class="grafico-colunas">

            <?php foreach ($vendasPorTotem as $totem): ?>

                <?php
                    $numeroTotem = $totem['numero_totem'] ?? '-';
                    $totalPedidosTotem = (int) ($totem['total_pedidos'] ?? 0);
                    $valorTotalTotem = (float) ($totem['valor_total'] ?? 0);

                    $alturaBarraTotem = ($totalPedidosTotem / $maiorQuantidadeTotem) * $alturaMaximaTotem;

                    if ($alturaBarraTotem < 12 && $totalPedidosTotem > 0) {
                        $alturaBarraTotem = 12;
                    }
                ?>

                <div class="grafico-coluna-item">
                    <div class="grafico-coluna-valor">
                        <?= esc($totalPedidosTotem) ?> pedido(s)
                    </div>

                    <div class="grafico-coluna-area">
                        <div
                            class="grafico-coluna-barra grafico-coluna-barra-totem"
                            style="height: <?= esc($alturaBarraTotem) ?>px;"
                        ></div>
                    </div>

                    <div class="grafico-coluna-label">
                        Totem <?= esc($numeroTotem) ?>
                    </div>

                    <div class="grafico-coluna-sub">
                        R$ <?= number_format($valorTotalTotem, 2, ',', '.') ?>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>
</section>

    <section class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 mb-1">Pedidos</h2>
                    <p class="text-muted mb-0">
                        Lista de pedidos dentro do período filtrado.
                    </p>
                </div>
            </div>

            <?php if (empty($pedidos)): ?>

                <div class="alert alert-light border mb-0">
                    Nenhum pedido encontrado.
                </div>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Totem</th>
                                <th>Status</th>
                                <th>Itens</th>
                                <th>Valor total</th>
                                <th>Data</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>

                                <?php
                                    $status = $pedido['status'] ?? 'recebido';

                                    $textoStatus = match ($status) {
                                        'em_preparo' => 'Em preparo',
                                        'cancelado'  => 'Cancelado',
                                        'finalizado' => 'Finalizado',
                                        'novo'       => 'Novo',
                                        'pendente'   => 'Pendente',
                                        default      => 'Recebido',
                                    };

                                    $classeBadge = match ($status) {
                                        'em_preparo' => 'bg-primary',
                                        'cancelado'  => 'bg-danger',
                                        'finalizado' => 'bg-success',
                                        default      => 'bg-secondary',
                                    };
                                ?>

                                <tr>
                                    <td>
                                        #<?= esc($pedido['id']) ?>
                                    </td>

                                    <td>
                                        <?= !empty($pedido['numero_totem']) ? 'Totem ' . esc($pedido['numero_totem']) : '-' ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= esc($classeBadge) ?>">
                                            <?= esc($textoStatus) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc((int) ($pedido['total_itens'] ?? 0)) ?>
                                    </td>

                                    <td>
                                        R$ <?= number_format((float) ($pedido['valor_total'] ?? 0), 2, ',', '.') ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($pedido['created_at'])): ?>
                                            <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $pager->links('default', 'template_pager') ?>
                </div>

            <?php endif; ?>
        </div>
    </section>

</div>

<?= $this->endSection() ?>
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Painel de Consumo</h1>
</div>

<div class="form-filtros">
    <form method="get" action="<?= site_url('admin/consumo') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Buscar produto</label>
                <input
                    type="text"
                    name="busca"
                    class="form-control"
                    placeholder="Nome do produto"
                    value="<?= esc($busca ?? '') ?>"
                >
            </div>

            <div class="col-md-2">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select">
                    <option value="">Todas</option>

                    <?php foreach ($categorias as $item): ?>
                        <option
                            value="<?= esc($item['categoria']) ?>"
                            <?= ($categoria ?? '') === $item['categoria'] ? 'selected' : '' ?>
                        >
                            <?= esc($item['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Data inicial</label>
                <input
                    type="date"
                    name="data_inicial"
                    class="form-control"
                    value="<?= esc($dataInicial ?? '') ?>"
                >
            </div>

            <div class="col-md-2">
                <label class="form-label">Data final</label>
                <input
                    type="date"
                    name="data_final"
                    class="form-control"
                    value="<?= esc($dataFinal ?? '') ?>"
                >
            </div>

            <div class="col-md-1">
                <label class="form-label">Página</label>
                <select name="por_pagina" class="form-select">
                    <option value="5" <?= (string) ($porPagina ?? '') === '5' ? 'selected' : '' ?>>5</option>
                    <option value="10" <?= (string) ($porPagina ?? '') === '10' ? 'selected' : '' ?>>10</option>
                    <option value="25" <?= (string) ($porPagina ?? '') === '25' ? 'selected' : '' ?>>25</option>
                    <option value="50" <?= (string) ($porPagina ?? '') === '50' ? 'selected' : '' ?>>50</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    Atualizar
                </button>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2 flex-wrap">
            <a
                href="<?= site_url('admin/consumo?periodo=7dias&por_pagina=' . ($porPagina ?? 10)) ?>"
                class="btn btn-sm btn-outline-primary"
            >
                Últimos 7 dias
            </a>

            <a
                href="<?= site_url('admin/consumo?periodo=sempre&por_pagina=' . ($porPagina ?? 10)) ?>"
                class="btn btn-sm btn-outline-secondary"
            >
                Desde sempre
            </a>

            <?php if ($busca || $categoria || $dataInicial || $dataFinal || $periodo): ?>
                <a href="<?= site_url('admin/consumo') ?>" class="btn btn-sm btn-secondary">
                    Limpar filtros
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card card-admin shadow-sm">
    <div class="card-body">
        <?php if (!empty($produtos)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle tabela-admin">
                    <thead class="table-dark">
                        <tr>
                            <th>Imagem</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Disponível</th>
                            <th>Estoque atual</th>
                            <th>Quantidade consumida</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <?php
                                $estoqueAtual = (int) ($produto['disponivel'] ?? $produto['estoque'] ?? 0);
                                $disponivel = $estoqueAtual > 0;
                            ?>

                            <tr>
                                <td>
                                    <?php if (!empty($produto['foto'])): ?>
                                        <img
                                            src="<?= base_url('uploads/produtos/' . $produto['foto']) ?>"
                                            class="foto-tabela"
                                            alt="Imagem do produto"
                                        >
                                    <?php else: ?>
                                        <span class="text-muted">Sem imagem</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= esc($produto['nome']) ?></td>

                                <td><?= esc($produto['categoria'] ?? '-') ?></td>

                                <td>
                                    <?php if ($disponivel): ?>
                                        <span class="badge-disponivel">✓</span>
                                    <?php else: ?>
                                        <span class="badge-indisponivel">×</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= esc($estoqueAtual) ?>
                                </td>

                                <td>
                                    <?= esc((int) ($produto['quantidade_consumida'] ?? 0)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?= $pager->links('default', 'template_pager') ?>
        <?php else: ?>
            <div class="alert alert-warning mb-0">
                Nenhum produto encontrado para os filtros informados.
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Produtos</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <a href='<?= site_url('admin/produtos/novo') ?>' class="btn btn-primary mb-3">Cadastrar novo produto</a>

        <?php if (!empty($produtos)) : ?>
            <form method='get' action='<?= site_url('admin/produtos') ?>'>
                <div class="row mb-3">
                    <div class="col-md-3 mb-2">
                        <input name="busca" value="<?= esc($busca ?? '') ?>" placeholder="Filtrar por nome" class="form-control" />
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="preco" class="form-select">
                            <option value="">Todos</option>
                            <option value="baixo">Abaixo de R$ 5</option>
                            <option value="medio">Entre R$ 5 e R$ 10</option>
                            <option value="alto">Acima de R$ 10</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="ordenacao" class="form-select">
                            <option value="asc">Preço Crescente</option>
                            <option value="desc">Preço Decrescente</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                    <div class="col-md-2 mb-2">
                        <?php if ($busca || $preco): ?>
                            <a href="<?= site_url('admin/produtos') ?>" class="btn btn-secondary w-100">Limpar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Foto</th>
                            <th>Qtd. disponível</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto) : ?>
                            <tr>
                                <td><?= esc($produto['id']) ?></td>
                                <td><?= esc($produto['nome']) ?></td>
                                <td><?= esc($produto['categoria'] ?? '-') ?></td>
                                <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                                <td>
                                    <?php if (!empty($produto['foto'])) : ?>
                                        <img src='<?= site_url('uploads/produtos/' . $produto['foto']) ?>' style="width: 100px; height: auto;" />
                                    <?php else : ?>
                                        <span>SEM FOTO</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($produto['disponivel']) && (int) $produto['disponivel'] > 0) : ?>
                                        <span class="badge bg-success"><?= esc((int) $produto['disponivel']) ?></span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href='<?= site_url('admin/produtos/editar/' . $produto['id']) ?>' class="btn btn-sm btn-warning">Editar</a>
                                    <a href='<?= site_url('admin/produtos/excluir/' . $produto['id']) ?>' class="btn btn-sm btn-danger" onclick='return confirm("Excluir?")'>Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?= $pager->links('default', 'template_pager'); ?>
        <?php else : ?>
            <div class="alert alert-warning">
                <p>Nenhum produto cadastrado.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

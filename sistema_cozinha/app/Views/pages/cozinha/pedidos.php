<?= $this->extend('templates/cozinha') ?>

<?= $this->section('title') ?>
Pedidos - Sistema Cozinha
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="cabecalho-pagina">
    <div>
        <h1>Pedidos recebidos</h1>
        <p>Acompanhe os pedidos enviados pelo sistema do cliente.</p>
    </div>
</section>

<section class="grade-pedidos">

    <?php if (empty($pedidos)): ?>

        <div class="card-vazio">
            Nenhum pedido foi recebido até o momento.
        </div>

    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>

            <?php
                $status = $pedido['status'] ?? 'recebido';

                $classeStatus = match ($status) {
                    'em_preparo' => 'pedido-em-preparo',
                    'cancelado'  => 'pedido-cancelado',
                    'finalizado' => 'pedido-finalizado',
                    default      => 'pedido-recebido',
                };

                $textoStatus = match ($status) {
                    'em_preparo' => 'Em preparo',
                    'cancelado'  => 'Cancelado',
                    'finalizado' => 'Finalizado',
                    default      => 'Recebido',
                };

                $valorTotal = (float) ($pedido['valor_total'] ?? 0);
                $totalItens = (int) ($pedido['total_itens'] ?? 0);
                $numeroTotem = $pedido['numero_totem'] ?? null;
            ?>

            <article class="card-pedido <?= esc($classeStatus) ?>">

                <div class="card-pedido-topo">
                    <div>
                        <h2>Pedido #<?= esc($pedido['id']) ?></h2>

                        <p class="totem-pedido">
                            Totem <?= !empty($numeroTotem) ? esc($numeroTotem) : '-' ?>
                        </p>
                    </div>

                    <span class="status status-<?= esc($status) ?>">
                        <?= esc($textoStatus) ?>
                    </span>
                </div>

                <div class="card-pedido-info">
                    <div>
                        <span>Total</span>
                        <strong>
                            R$ <?= number_format($valorTotal, 2, ',', '.') ?>
                        </strong>
                    </div>

                    <div>
                        <span>Itens</span>
                        <strong>
                            <?= esc($totalItens) ?>
                        </strong>
                    </div>
                </div>

                <?php if (!empty($pedido['created_at'])): ?>
                    <p class="data-pedido">
                        Criado em <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                    </p>
                <?php endif; ?>

                <div class="acoes-pedido">
                    <a
                        href="<?= site_url('cozinha/pedido/status/' . $pedido['id'] . '/recebido') ?>"
                        class="btn-status btn-recebido"
                    >
                        Recebido
                    </a>

                    <a
                        href="<?= site_url('cozinha/pedido/status/' . $pedido['id'] . '/em_preparo') ?>"
                        class="btn-status btn-preparo"
                    >
                        Em preparo
                    </a>

                    <a
                        href="<?= site_url('cozinha/pedido/status/' . $pedido['id'] . '/cancelado') ?>"
                        class="btn-status btn-cancelado"
                        onclick="return confirm('Cancelar este pedido?')"
                    >
                        Cancelar
                    </a>

                    <a
                        href="<?= site_url('cozinha/pedido/status/' . $pedido['id'] . '/finalizado') ?>"
                        class="btn-status btn-finalizado"
                    >
                        Finalizar
                    </a>
                </div>

                <a href="<?= site_url('cozinha/pedido/' . $pedido['id']) ?>" class="botao-detalhes">
                    Ver detalhes
                </a>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    setInterval(function () {
        window.location.reload();
    }, 5000);
</script>

<?= $this->endSection() ?>
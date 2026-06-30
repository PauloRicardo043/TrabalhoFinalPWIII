<?= $this->extend('templates/cozinha') ?>

<?= $this->section('title') ?>
Detalhes do Pedido - Sistema Cozinha
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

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

<section class="cabecalho-pagina">
    <div>
        <h1>Pedido #<?= esc($pedido['id']) ?></h1>

        <p>
            Totem:
            <strong>
                <?= !empty($numeroTotem) ? esc($numeroTotem) : '-' ?>
            </strong>
        </p>

        <p>
            Status:
            <span class="status status-<?= esc($status) ?>">
                <?= esc($textoStatus) ?>
            </span>
        </p>
    </div>

    <a href="<?= site_url('cozinha/pedidos') ?>" class="botao-voltar">
        Voltar
    </a>
</section>

<section class="card-detalhes <?= esc($classeStatus) ?>">

    <div class="resumo-pedido">
        <div>
            <span>Totem</span>
            <strong>
                <?= !empty($numeroTotem) ? esc($numeroTotem) : '-' ?>
            </strong>
        </div>

        <div>
            <span>Total do pedido</span>
            <strong>
                R$ <?= number_format($valorTotal, 2, ',', '.') ?>
            </strong>
        </div>

        <div>
            <span>Total de itens</span>
            <strong>
                <?= esc($totalItens) ?>
            </strong>
        </div>

        <?php if (!empty($pedido['created_at'])): ?>
            <div>
                <span>Data do pedido</span>
                <strong>
                    <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                </strong>
            </div>
        <?php endif; ?>
    </div>

    <h2>Itens do pedido</h2>

    <?php if (empty($itens)): ?>

        <div class="card-vazio">
            Nenhum item encontrado para este pedido.
        </div>

    <?php else: ?>

        <div class="lista-itens-detalhes">

            <?php foreach ($itens as $item): ?>

                <?php
                    $nomeProduto = $item['nome_produto'] ?? $item['nome'] ?? 'Produto';
                    $quantidade = (int) ($item['quantidade'] ?? 0);
                    $precoUnitario = (float) ($item['preco_unitario'] ?? 0);

                    if (isset($item['subtotal'])) {
                        $subtotal = (float) $item['subtotal'];
                    } else {
                        $subtotal = $quantidade * $precoUnitario;
                    }
                ?>

                <div class="card-item-pedido">

                    <div class="info-item">
                        <strong><?= esc($nomeProduto) ?></strong>

                        <span>
                            Quantidade: <?= esc($quantidade) ?>
                        </span>

                        <span>
                            Unitário: R$ <?= number_format($precoUnitario, 2, ',', '.') ?>
                        </span>
                    </div>

                    <div class="subtotal-item">
                        R$ <?= number_format($subtotal, 2, ',', '.') ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <div class="acoes-detalhes acoes-pedido">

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

</section>

<?= $this->endSection() ?>
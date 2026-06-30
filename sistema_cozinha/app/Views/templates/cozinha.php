<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $this->renderSection('title') ?: 'Sistema Cozinha' ?></title>

    <link rel="stylesheet" href="<?= base_url('css/cozinha.css') ?>">
</head>
<body>

    <header class="topo-sistema">
        <div>
            <strong>Sistema Cozinha</strong>
            <span>Recebimento de pedidos da cantina</span>
        </div>

        <a href="<?= site_url('cozinha/pedidos') ?>">
            Pedidos
        </a>
    </header>

    <main class="container-cozinha">

        <?php if (session()->getFlashdata('sucesso')): ?>
            <div class="alerta sucesso">
                <?= session()->getFlashdata('sucesso') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('erro')): ?>
            <div class="alerta erro">
                <?= session()->getFlashdata('erro') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('conteudo') ?>

    </main>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
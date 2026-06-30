<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Nota do Pedido
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="totem-nota">

    <article class="nota-card">

        <header class="nota-topo">
            <span>Pedido realizado</span>
            <h1>#<?= esc($idPedido) ?></h1>
            <p>Guarde este número para acompanhar seu pedido.</p>
        </header>

        <section id="itens-nota" class="nota-itens">
            <p>Carregando itens...</p>
        </section>

        <footer class="nota-total">
            Total: R$ <span id="total-nota">00,00</span>
        </footer>

        <div class="nota-acoes">
            <a href="<?= site_url('pedido/acompanhar/' . $idPedido) ?>" class="btn-acompanhar">
                Acompanhar meu pedido
            </a>

            <a href="<?= site_url('inicio') ?>" class="btn-link-inicio">
                Voltar para o início
            </a>
        </div>

    </article>

</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const ID_PEDIDO = <?= json_encode($idPedido) ?>;
</script>

<script src="<?= base_url('js/nota.js') ?>?v=<?= time() ?>"></script>
<?= $this->endSection() ?>
<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Acompanhar Pedido
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="totem-acompanhamento">

    <article class="acompanhamento-card">

        <header class="acompanhamento-topo">
            <span>Pedido</span>
            <h1>#<?= esc($idPedido) ?></h1>
            <p>Acompanhe o preparo do seu pedido.</p>
        </header>

        <div class="status-box">
            <span>Status atual</span>
            <strong id="status-pedido">Carregando...</strong>
        </div>

        <div class="status-linha">
            <div class="status-etapa" id="etapa-recebido">
                <strong>1</strong>
                <span>Recebido</span>
            </div>

            <div class="status-etapa" id="etapa-preparo">
                <strong>2</strong>
                <span>Em preparo</span>
            </div>

            <div class="status-etapa" id="etapa-finalizado">
                <strong>3</strong>
                <span>Finalizado</span>
            </div>
        </div>

        <div id="mensagem-finalizado" class="mensagem-finalizado d-none">
            Seu pedido foi finalizado. Retornando para a tela inicial...
        </div>

        <a href="<?= site_url('inicio') ?>" class="btn-link-inicio">
            Voltar para o início
        </a>

    </article>

</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const ID_PEDIDO = <?= json_encode($idPedido) ?>;
</script>

<script src="<?= base_url('js/acompanhar.js') ?>?v=<?= time() ?>"></script>
<?= $this->endSection() ?>
<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Início - Sistema de Pedidos
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="tela-inicial">
    <div class="card-inicial">
        <div class="logo-area">
            <div class="logo-circulo">
                Pedido
            </div>
        </div>

        <h1>Sistema de Pedidos</h1>

        <p>
            Totem selecionado:
            <strong id="numero-totem-atual">...</strong>
        </p>

        <p>
            Escolha seus produtos, revise o carrinho e confirme seu pedido.
        </p>

        <a href="<?= site_url('pedido/produtos') ?>" class="botao-principal">
            Iniciar pedido
        </a>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        let numeroTotem = sessionStorage.getItem('numero_totem');

        if (!numeroTotem) {
            numeroTotem = localStorage.getItem('numero_totem_atual');
        }

        if (!numeroTotem) {
            window.location.href = '<?= site_url() ?>';
            return;
        }

        sessionStorage.setItem('numero_totem', numeroTotem);

        document.getElementById('numero-totem-atual').innerText = numeroTotem;
    });
</script>

<?= $this->endSection() ?>
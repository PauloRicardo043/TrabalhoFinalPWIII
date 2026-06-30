<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Carrinho - Sistema de Pedidos
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="tela-pedido">
    <div class="caixa-pedido">

        <header class="topo-carrinho">
            <h1>Carrinho</h1>

            <div class="total-carrinho-detalhe">
                R$ <span id="valor-total-carrinho">00,00</span>
            </div>
        </header>

        <section id="itens-carrinho" class="itens-carrinho">
            <!-- Os itens serão carregados pelo JavaScript -->
        </section>

        <footer class="rodape-carrinho">
            <button type="button" class="botao-secundario" onclick="cancelarPedido()">
                Cancelar
            </button>

            <button type="button" class="botao-principal" onclick="confirmarPedido()">
                Confirmar
            </button>
        </footer>

    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/carrinho.js') ?>?v=<?= time() ?>"></script>
<?= $this->endSection() ?>
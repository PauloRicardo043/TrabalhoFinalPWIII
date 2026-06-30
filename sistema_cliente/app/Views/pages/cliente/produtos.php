<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Produtos - Sistema de Pedidos
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="tela-produtos-totem">
    <header class="topo-totem">
        <div>
            <h1>Escolha seu pedido</h1>
            <p>Toque em adicionar para montar seu pedido.</p>
        </div>
    </header>

    <nav class="barra-categorias">
        <button type="button" class="categoria-btn ativo" onclick="filtrarProdutos('Todos', this)">
            Todos
        </button>

        <button type="button" class="categoria-btn" onclick="filtrarProdutos('Lanches', this)">
            Lanches
        </button>

        <button type="button" class="categoria-btn" onclick="filtrarProdutos('Bebidas', this)">
            Bebidas
        </button>
    </nav>

    <section id="lista-produtos" class="grade-produtos">
        <div class="mensagem-produtos">
            Carregando produtos...
        </div>
    </section>

    <a href="<?= site_url('pedido/carrinho') ?>" class="carrinho-flutuante">
        <span>Carrinho</span>
        <strong>R$ <span id="total-carrinho">00,00</span></strong>
    </a>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/produtos.js') ?>?v=<?= time() ?>"></script>
<?= $this->endSection() ?>
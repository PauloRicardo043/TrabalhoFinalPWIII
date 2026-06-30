<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<form method="post" action="<?= site_url('admin/produtos/salvar'); ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <?php if (isset($produto) && $produto) : ?>
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= old('nome', $produto['nome'] ?? '') ?>">
    </div>

    <div class="mb-3">
    <label class="form-label">Categoria</label>

    <select name="categoria" class="form-select" required>
        <option value="">Selecione uma categoria</option>

        <option 
            value="Lanches" 
            <?= old('categoria', $produto['categoria'] ?? '') === 'Lanches' ? 'selected' : '' ?>
        >
            Lanches
        </option>

        <option 
            value="Bebidas" 
            <?= old('categoria', $produto['categoria'] ?? '') === 'Bebidas' ? 'selected' : '' ?>
        >
            Bebidas
        </option>
    </select>
</div>

    <div class="mb-3">
        <label class="form-label">Preço</label>
        <input type="number" step="0.01" name="preco" class="form-control" value="<?= old('preco', $produto['preco'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label class="form-label">Quantidade disponível</label>
        <input
            type="number"
            name="disponivel"
            class="form-control"
            min="0"
            step="1"
            value="<?= old('disponivel', (string) ($produto['disponivel'] ?? 0)) ?>"
            placeholder="Ex.: 10"
        >
    </div>

    <?php if (isset($produto) && $produto && !empty($produto['foto'])) : ?>
        <div class="mb-3">
            <p>Foto atual:</p>
            <img src="<?= base_url('uploads/produtos/' . $produto['foto']) ?>" width="120" alt="Foto do produto">
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary"><?= (isset($produto) && $produto) ? 'Atualizar' : 'Cadastrar' ?></button>
</form>

<?= $this->endSection() ?>

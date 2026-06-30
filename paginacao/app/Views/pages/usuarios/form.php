<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<?php
$isUpdate = !empty($usuarioEditado);
$titulo = $isUpdate ? 'Editar usuário' : 'Cadastrar usuário';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0"><?= esc($titulo) ?></h1>

    <a href="<?= site_url('admin/usuarios') ?>" class="btn btn-secondary">
        Voltar
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ((array) session()->getFlashdata('errors') as $erro): ?>
                <li><?= esc($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card card-admin shadow-sm">
    <div class="card-body">
        <form 
            action="<?= site_url('admin/usuarios/salvar') ?>" 
            method="post" 
            enctype="multipart/form-data"
        >
            <?= csrf_field() ?>

            <?php if ($isUpdate): ?>
                <input type="hidden" name="id" value="<?= esc($usuarioEditado['id']) ?>">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input 
                            type="text" 
                            name="nome" 
                            class="form-control" 
                            value="<?= old('nome', $usuarioEditado['nome'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="<?= old('email', $usuarioEditado['email'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Senha
                            <?php if ($isUpdate): ?>
                                <small class="text-muted">(deixe em branco para manter a senha atual)</small>
                            <?php endif; ?>
                        </label>

                        <input 
                            type="password" 
                            name="senha" 
                            class="form-control"
                            <?= $isUpdate ? '' : 'required' ?>
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option 
                                value="user" 
                                <?= old('tipo', $usuarioEditado['tipo'] ?? 'user') === 'user' ? 'selected' : '' ?>
                            >
                                Usuário comum
                            </option>

                            <option 
                                value="admin" 
                                <?= old('tipo', $usuarioEditado['tipo'] ?? '') === 'admin' ? 'selected' : '' ?>
                            >
                                Super Administrador
                            </option>
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            name="bloqueado" 
                            value="1" 
                            id="bloqueado"
                            <?= (int) old('bloqueado', $usuarioEditado['bloqueado'] ?? 0) === 1 ? 'checked' : '' ?>
                        >

                        <label class="form-check-label" for="bloqueado">
                            Usuário bloqueado
                        </label>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Foto do perfil</label>

                        <?php if ($isUpdate && !empty($usuarioEditado['foto'])): ?>
                            <div class="mb-3">
                                <img 
                                    src="<?= base_url('uploads/usuarios/' . $usuarioEditado['foto']) ?>" 
                                    class="foto-perfil-preview"
                                    alt="Foto do usuário"
                                >
                            </div>
                        <?php endif; ?>

                        <input 
                            type="file" 
                            name="foto" 
                            class="form-control"
                            accept="image/*"
                        >

                        <small class="text-muted">
                            Formatos aceitos: JPG, PNG ou GIF. Máximo: 2MB.
                        </small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Salvar
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Meu Perfil</h1>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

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
            action="<?= site_url('perfil/salvar') ?>" 
            method="post" 
            enctype="multipart/form-data"
        >
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>

                        <input 
                            type="text" 
                            name="nome" 
                            class="form-control" 
                            value="<?= old('nome', $usuario['nome'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="<?= old('email', $usuario['email'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Nova senha
                            <small class="text-muted">(deixe em branco para manter a senha atual)</small>
                        </label>

                        <input 
                            type="password" 
                            name="senha" 
                            class="form-control"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de usuário</label>

                        <input 
                            type="text" 
                            class="form-control" 
                            value="<?= ($usuario['tipo'] ?? '') === 'admin' ? 'Super Administrador' : 'Usuário comum' ?>"
                            disabled
                        >
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Foto do perfil</label>

                        <div class="mb-3">
                            <?php if (!empty($usuario['foto'])): ?>
                                <img 
                                    src="<?= base_url('uploads/usuarios/' . $usuario['foto']) ?>" 
                                    class="foto-perfil-preview"
                                    alt="Foto do perfil"
                                >
                            <?php else: ?>
                                <div class="foto-perfil-preview d-flex align-items-center justify-content-center bg-light text-muted">
                                    Sem foto
                                </div>
                            <?php endif; ?>
                        </div>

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
                Salvar alterações
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
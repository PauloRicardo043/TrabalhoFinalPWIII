<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Usuários</h1>

    <a href="<?= site_url('admin/usuarios/novo') ?>" class="btn btn-primary">
        Cadastrar usuário
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="form-filtros">
    <form method="get" action="<?= site_url('admin/usuarios') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input 
                    type="text" 
                    name="busca" 
                    class="form-control" 
                    placeholder="Nome ou email"
                    value="<?= esc($busca ?? '') ?>"
                >
            </div>

            <div class="col-md-2">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    <option value="admin" <?= ($tipo ?? '') === 'admin' ? 'selected' : '' ?>>
                        Admin
                    </option>
                    <option value="user" <?= ($tipo ?? '') === 'user' ? 'selected' : '' ?>>
                        Usuário
                    </option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="0" <?= ($status ?? '') === '0' ? 'selected' : '' ?>>
                        Ativo
                    </option>
                    <option value="1" <?= ($status ?? '') === '1' ? 'selected' : '' ?>>
                        Bloqueado
                    </option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Por página</label>
                <select name="por_pagina" class="form-select">
                    <option value="5" <?= (string) ($porPagina ?? '') === '5' ? 'selected' : '' ?>>5</option>
                    <option value="10" <?= (string) ($porPagina ?? '') === '10' ? 'selected' : '' ?>>10</option>
                    <option value="25" <?= (string) ($porPagina ?? '') === '25' ? 'selected' : '' ?>>25</option>
                    <option value="50" <?= (string) ($porPagina ?? '') === '50' ? 'selected' : '' ?>>50</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    Filtrar
                </button>
            </div>
        </div>

        <?php if ($busca || $tipo || $status !== ''): ?>
            <div class="mt-2">
                <a href="<?= site_url('admin/usuarios') ?>" class="btn btn-sm btn-secondary">
                    Limpar filtros
                </a>
            </div>
        <?php endif; ?>
    </form>
</div>

<div class="card card-admin shadow-sm">
    <div class="card-body">
        <?php if (!empty($usuarios)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle tabela-admin">
                    <thead class="table-dark">
                        <tr>
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th>Criado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($usuario['foto'])): ?>
                                        <img 
                                            src="<?= base_url('uploads/usuarios/' . $usuario['foto']) ?>" 
                                            class="foto-tabela"
                                            alt="Foto do usuário"
                                        >
                                    <?php else: ?>
                                        <span class="text-muted">Sem foto</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= esc($usuario['nome'] ?? '-') ?></td>

                                <td><?= esc($usuario['email']) ?></td>

                                <td>
                                    <?php if (($usuario['tipo'] ?? '') === 'admin'): ?>
                                        <span class="badge bg-dark">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Usuário</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ((int) ($usuario['bloqueado'] ?? 0) === 1): ?>
                                        <span class="badge bg-danger">Bloqueado</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Ativo</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= !empty($usuario['created_at']) 
                                        ? date('d/m/Y H:i', strtotime($usuario['created_at'])) 
                                        : '-' 
                                    ?>
                                </td>

                                <td>
                                    <a 
                                        href="<?= site_url('admin/usuarios/editar/' . $usuario['id']) ?>" 
                                        class="btn btn-sm btn-warning"
                                    >
                                        Editar
                                    </a>

                                    <?php if ((int) ($usuario['bloqueado'] ?? 0) === 1): ?>
                                        <a 
                                            href="<?= site_url('admin/usuarios/desbloquear/' . $usuario['id']) ?>" 
                                            class="btn btn-sm btn-success"
                                            onclick="return confirm('Desbloquear este usuário?')"
                                        >
                                            Desbloquear
                                        </a>
                                    <?php else: ?>
                                        <a 
                                            href="<?= site_url('admin/usuarios/bloquear/' . $usuario['id']) ?>" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Bloquear este usuário?')"
                                        >
                                            Bloquear
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?= $pager->links('default', 'template_pager') ?>
        <?php else: ?>
            <div class="alert alert-warning mb-0">
                Nenhum usuário encontrado.
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
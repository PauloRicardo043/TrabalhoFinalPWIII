<?php
$usuario = session()->get('usuario');
$tipoUsuario = $usuario['tipo'] ?? 'user';
$emailUsuario = $usuario['email'] ?? '';
$nomeUsuario = $usuario['nome'] ?? $emailUsuario;

$uri = service('uri');
$segmento1 = $uri->getSegment(1);
$segmento2 = $uri->getSegment(2);

function menuAtivo($segmento1, $segmento2, $esperado1, $esperado2 = null)
{
    if ($esperado2 === null) {
        return $segmento1 === $esperado1 ? 'ativo' : '';
    }

    return ($segmento1 === $esperado1 && $segmento2 === $esperado2) ? 'ativo' : '';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cantina</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('css/admin.css') ?>" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-dark bg-dark px-3 admin-navbar">
        <div class="d-flex align-items-center">
            <button 
                class="btn btn-outline-light d-md-none me-2" 
                type="button" 
                data-bs-toggle="offcanvas" 
                data-bs-target="#menuMobile" 
                aria-controls="menuMobile"
            >
                ☰
            </button>

            <a class="navbar-brand mb-0" href="<?= site_url('admin/produtos') ?>">
                Cantina
            </a>
        </div>

        <div class="d-flex align-items-center gap-2 text-white usuario-topo">
    <?php if (!empty($usuario['foto'])): ?>
        <img 
            src="<?= base_url('uploads/usuarios/' . $usuario['foto']) ?>" 
            alt="Foto do usuário"
            style="width: 34px; height: 34px; object-fit: cover; border-radius: 50%; border: 1px solid #fff;"
        >
    <?php endif; ?>

    <span>
        <?= esc($nomeUsuario) ?>
    </span>
</div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <aside class="col-md-3 col-lg-2 bg-white sidebar-desktop p-3 d-none d-md-block">
                <h6 class="menu-titulo">Menu</h6>

                <a 
                    href="<?= site_url('admin/produtos') ?>" 
                    class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'produtos') ?>"
                >
                    Produtos
                </a>

                <?php if ($tipoUsuario === 'admin'): ?>
                    <a 
                        href="<?= site_url('admin/usuarios') ?>" 
                        class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'usuarios') ?>"
                    >
                        Usuários
                    </a>
                <?php else: ?>
                    <a 
                        href="<?= site_url('perfil') ?>" 
                        class="menu-link <?= menuAtivo($segmento1, $segmento2, 'perfil') ?>"
                    >
                        Perfil
                    </a>
                <?php endif; ?>

                <a 
                    href="<?= site_url('admin/consumo') ?>" 
                    class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'consumo') ?>"
                >
                    Painel de Consumo
                </a>

                <a 
                    href="<?= site_url('admin/vendas') ?>" 
                    class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'vendas') ?>"
                >
                    Painel de Vendas
                </a>

                <?php if (session()->get('logado')): ?>
                    <a href="<?= site_url('logout') ?>" class="menu-link">
                        Sair
                    </a>
                <?php endif; ?>
            </aside>

            <main class="col-12 col-md-9 col-lg-10 px-3 px-md-4 py-4 conteudo-admin">
                <?= $this->renderSection('conteudo') ?>
            </main>

        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile" aria-labelledby="menuMobileLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="menuMobileLabel">Menu</h5>

            <button 
                type="button" 
                class="btn-close" 
                data-bs-dismiss="offcanvas" 
                aria-label="Fechar"
            ></button>
        </div>

        <div class="offcanvas-body">
            <a 
                href="<?= site_url('admin/produtos') ?>" 
                class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'produtos') ?>"
            >
                Produtos
            </a>

            <?php if ($tipoUsuario === 'admin'): ?>
                <a 
                    href="<?= site_url('admin/usuarios') ?>" 
                    class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'usuarios') ?>"
                >
                    Usuários
                </a>
            <?php else: ?>
                <a 
                    href="<?= site_url('perfil') ?>" 
                    class="menu-link <?= menuAtivo($segmento1, $segmento2, 'perfil') ?>"
                >
                    Perfil
                </a>
            <?php endif; ?>

            <a 
                href="<?= site_url('admin/consumo') ?>" 
                class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'consumo') ?>"
            >
                Painel de Consumo
            </a>

            <a 
                href="<?= site_url('admin/vendas') ?>" 
                class="menu-link <?= menuAtivo($segmento1, $segmento2, 'admin', 'vendas') ?>"
            >
                Painel de Vendas
            </a>

            <?php if (session()->get('logado')): ?>
                <a href="<?= site_url('logout') ?>" class="menu-link">
                    Sair
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
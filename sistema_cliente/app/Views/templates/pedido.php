<?php
$publicPath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$cssPedido = $publicPath . '/css/pedido.css?v=' . time();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $this->renderSection('title') ?: 'Sistema de Pedidos' ?></title>

    <link rel="stylesheet" href="<?= $cssPedido ?>">
</head>
<body>

    <?= $this->renderSection('conteudo') ?>

    <script>
        const BASE_URL = "<?= rtrim(site_url(), '/') ?>";
        const API_KEY = "<?= esc(env('API_KEY'), 'js') ?>";
    </script>

    <script>
        const TOTEM_STORAGE_KEY = 'totens_em_uso';
        const TOTEM_EXPIRACAO_MS = 10000;
        let totemTabId = null;
        let totemHeartbeat = null;

        function inicializarReservaTotem() {
            const navegacao = performance.getEntriesByType('navigation')[0];
            const foiReload =
                (navegacao && navegacao.type === 'reload') ||
                (performance.navigation && performance.navigation.type === 1);

            totemTabId = sessionStorage.getItem('totemTabId') || 'tab-' + Date.now() + '-' + Math.random().toString(36).slice(2);
            sessionStorage.setItem('totemTabId', totemTabId);

            if (foiReload && totemTabId) {
                removerReservaPorTabId(totemTabId);
                sessionStorage.removeItem('numero_totem');
                localStorage.removeItem('numero_totem_atual');
                document.cookie = 'numero_totem=; path=/; max-age=0';
            }

            limparTotensExpirados();

            if (totemHeartbeat) {
                clearInterval(totemHeartbeat);
            }

            const numeroPersistido = sessionStorage.getItem('numero_totem') || localStorage.getItem('numero_totem_atual');

            if (numeroPersistido) {
                sessionStorage.setItem('numero_totem', String(numeroPersistido));
                localStorage.setItem('numero_totem_atual', String(numeroPersistido));
                registrarTotemAtivo(Number(numeroPersistido));
            }

            totemHeartbeat = setInterval(function () {
                const numeroAtual = sessionStorage.getItem('numero_totem') || localStorage.getItem('numero_totem_atual');

                if (numeroAtual) {
                    sessionStorage.setItem('numero_totem', String(numeroAtual));
                    localStorage.setItem('numero_totem_atual', String(numeroAtual));
                    registrarTotemAtivo(Number(numeroAtual));
                } else {
                    removerReservaPorTabId(totemTabId);
                }
            }, 3000);
        }

        function registrarTotemAtivo(numero) {
            const ativos = getTotensAtivos().filter(function (item) {
                return item.tabId !== totemTabId;
            });

            ativos.push({
                tabId: totemTabId,
                numero: Number(numero),
                atualizadoEm: Date.now()
            });

            localStorage.setItem(TOTEM_STORAGE_KEY, JSON.stringify(ativos));
        }

        function getTotensAtivos() {
            limparTotensExpirados();

            try {
                return JSON.parse(localStorage.getItem(TOTEM_STORAGE_KEY) || '[]');
            } catch (error) {
                return [];
            }
        }

        function limparTotensExpirados() {
            try {
                const ativos = JSON.parse(localStorage.getItem(TOTEM_STORAGE_KEY) || '[]');
                const recentes = ativos.filter(function (item) {
                    return Date.now() - (item.atualizadoEm || 0) < TOTEM_EXPIRACAO_MS;
                });

                if (recentes.length !== ativos.length) {
                    localStorage.setItem(TOTEM_STORAGE_KEY, JSON.stringify(recentes));
                }
            } catch (error) {
                localStorage.removeItem(TOTEM_STORAGE_KEY);
            }
        }

        function removerReservaPorTabId(idDaAba) {
            if (!idDaAba) {
                return;
            }

            try {
                const ativos = JSON.parse(localStorage.getItem(TOTEM_STORAGE_KEY) || '[]');
                const restantes = ativos.filter(function (item) {
                    return item.tabId !== idDaAba;
                });

                localStorage.setItem(TOTEM_STORAGE_KEY, JSON.stringify(restantes));
            } catch (error) {
                localStorage.removeItem(TOTEM_STORAGE_KEY);
            }
        }

        document.addEventListener('DOMContentLoaded', inicializarReservaTotem);
    </script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
<?= $this->extend('templates/pedido') ?>

<?= $this->section('title') ?>
Identificação do Totem
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>

<section class="tela-selecao-totem">
    <div class="card-selecao-totem">
        <h1>Identificar Totem</h1>

        <p>
            Selecione o número deste totem para iniciar o sistema.
        </p>

        <div id="grade-totens" class="grade-totens">
            <div class="mensagem-produtos">
                Carregando totens...
            </div>
        </div>

        <button type="button" class="botao-adicionar-totem" onclick="adicionarNovoTotem()">
            + Adicionar totem
        </button>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        sessionStorage.removeItem('numero_totem');
        localStorage.removeItem('numero_totem_atual');
        localStorage.removeItem('carrinho');

        window.addEventListener('storage', function (evento) {
            if (evento.key === TOTEM_STORAGE_KEY) {
                carregarTotens();
            }
        });

        carregarTotens();
    });

    function carregarTotens() {
        const grade = document.getElementById('grade-totens');

        fetch('api/totens')
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status + ' - ' + response.statusText);
                }
                return response.json();
            })
            .then(resposta => {
                if (!resposta.status) {
                    grade.innerHTML = `
                        <div class="mensagem-produtos">
                            Não foi possível carregar os totens.
                        </div>
                    `;
                    console.error('Erro no retorno da API de totens:', resposta);
                    return;
                }

                montarTotens(resposta.totens || []);
            })
            .catch(error => {
                console.error('Falha ao carregar totens:', error);
                grade.innerHTML = `
                    <div class="mensagem-produtos">
                        Erro ao carregar os totens.<br><small>${error.message}</small>
                    </div>
                `;
            });
    }

    function montarTotens(totens) {
        const grade = document.getElementById('grade-totens');
        const ativos = lerTotensAtivos();

        grade.innerHTML = '';

        if (!totens.length) {
            grade.innerHTML = `
                <div class="mensagem-produtos">
                    Nenhum totem cadastrado.
                </div>
            `;
            return;
        }

        totens.forEach(function (totem) {
            const numero = Number(totem.numero);
            const indisponivel = ativos.some(function (item) {
                return Number(item.numero) === numero;
            });

            const botao = document.createElement('button');

            botao.type = 'button';
            botao.innerText = totem.numero;
            botao.disabled = indisponivel;
            botao.classList.toggle('botao-totem-indisponivel', indisponivel);

            if (indisponivel) {
                botao.title = 'Totem indisponível';
                botao.setAttribute('aria-disabled', 'true');
            }

            botao.onclick = function () {
                if (indisponivel) {
                    return;
                }

                selecionarTotem(numero);
            };

            grade.appendChild(botao);
        });
    }

    function selecionarTotem(numero) {
        registrarTotemAtivo(numero);
        sessionStorage.setItem('numero_totem', String(numero));
        localStorage.setItem('numero_totem_atual', String(numero));
        document.cookie = 'numero_totem=' + encodeURIComponent(numero) + '; path=/; max-age=3600';
        window.location.href = '<?= site_url('inicio') ?>';
    }

    function adicionarNovoTotem() {
        fetch('api/totens', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        })
            .then(response => response.json())
            .then(resposta => {
                if (!resposta.status) {
                    alert(resposta.message || 'Não foi possível adicionar o totem.');
                    return;
                }

                carregarTotens();
            })
            .catch(() => {
                alert('Erro ao adicionar o totem.');
            });
    }

    function lerTotensAtivos() {
        return window.getTotensAtivos ? window.getTotensAtivos() : [];
    }
</script>

<?= $this->endSection() ?>
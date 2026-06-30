let produtos = [];
let timerInatividade = null;

document.addEventListener('DOMContentLoaded', function () {
    carregarProdutos();
    atualizarTotalCarrinho();
    iniciarControleInatividade();
});

function carregarProdutos() {
    fetch(BASE_URL + '/api/produtos', {
        headers: {
            'apiKey': API_KEY
        }
    })
        .then(response => response.json())
        .then(resposta => {
            console.log('Resposta da API produtos:', resposta);

            if (Array.isArray(resposta)) {
                produtos = resposta;
            } else if (Array.isArray(resposta.produtos)) {
                produtos = resposta.produtos;
            } else if (Array.isArray(resposta.data)) {
                produtos = resposta.data;
            } else if (Array.isArray(resposta.dados)) {
                produtos = resposta.dados;
            } else {
                produtos = [];
            }

            if (!produtos.length) {
                mostrarMensagemProdutos('Nenhum produto encontrado. Verifique se a API está retornando os produtos.');
                return;
            }

            mostrarProdutos(produtos);
        })
        .catch(error => {
            console.error('Erro ao buscar produtos:', error);
            mostrarMensagemProdutos('Erro ao carregar produtos.');
        });
}

function mostrarProdutos(listaProdutos) {
    const lista = document.getElementById('lista-produtos');

    lista.innerHTML = '';

    listaProdutos.forEach(function (produto) {
        const card = document.createElement('div');
        card.classList.add('produto-totem-card');

        const temFoto = produto.foto && produto.foto !== '';
        const caminhoFoto = temFoto ? 'http://localhost/paginacao/uploads/produtos/' + produto.foto : '';
        const estoqueDisponivel = Number(produto.disponivel ?? produto.estoque ?? 0);
        const indisponivel = estoqueDisponivel <= 0;

        card.innerHTML = `
            <div class="produto-totem-imagem">
                ${
                    temFoto
                        ? `<img src="${caminhoFoto}" alt="${produto.nome}">`
                        : `<span>${produto.nome}</span>`
                }
            </div>

            <div class="produto-totem-info">
                <span class="produto-categoria">${produto.categoria || ''}</span>

                <h3>${produto.nome}</h3>

                <strong>R$ ${formatarMoeda(produto.preco)}</strong>

                <div class="produto-rodape-card">
                    <span class="badge-estoque ${indisponivel ? 'indisponivel' : ''}">
                        ${indisponivel ? 'Indisponível' : 'Em estoque'}
                    </span>

                    <button 
                        type="button"
                        class="botao-adicionar-produto ${indisponivel ? 'botao-indisponivel' : ''}"
                        onclick="${indisponivel ? 'mostrarAvisoIndisponivel()' : `adicionarAoCarrinho(${produto.id})`}"
                        title="${indisponivel ? 'Produto indisponível' : 'Adicionar produto'}"
                        ${indisponivel ? 'disabled' : ''}
                    >
                        ${indisponivel ? '×' : '+'}
                    </button>
                </div>
            </div>
        `;

        lista.appendChild(card);
    });
}

function filtrarProdutos(categoria, botaoClicado) {
    document.querySelectorAll('.categoria-btn').forEach(function (botao) {
        botao.classList.remove('ativo');
    });

    botaoClicado.classList.add('ativo');

    if (categoria === 'Todos') {
        mostrarProdutos(produtos);
        return;
    }

    const filtrados = produtos.filter(function (produto) {
        return produto.categoria === categoria;
    });

    if (!filtrados.length) {
        mostrarMensagemProdutos('Nenhum produto encontrado nesta categoria.');
        return;
    }

    mostrarProdutos(filtrados);
}

function adicionarAoCarrinho(idProduto) {
    const produto = produtos.find(function (item) {
        return Number(item.id) === Number(idProduto);
    });

    if (!produto) {
        alert('Produto não encontrado.');
        return;
    }

    const estoqueDisponivel = Number(produto.disponivel ?? produto.estoque ?? 0);

    if (estoqueDisponivel <= 0) {
        alert('produto indisponivel');
        return;
    }

    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    const itemExistente = carrinho.find(function (item) {
        return Number(item.id) === Number(idProduto);
    });

    if (itemExistente) {
        itemExistente.quantidade++;
    } else {
        carrinho.push({
            id: Number(produto.id),
            nome: produto.nome,
            preco: Number(produto.preco),
            quantidade: 1
        });
    }

    localStorage.setItem('carrinho', JSON.stringify(carrinho));

    atualizarTotalCarrinho();
    mostrarAvisoProduto(produto.nome + ' adicionado ao carrinho');
}

function atualizarTotalCarrinho() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    let total = 0;

    carrinho.forEach(function (item) {
        total += Number(item.preco) * Number(item.quantidade);
    });

    const campoTotal = document.getElementById('total-carrinho');

    if (campoTotal) {
        campoTotal.innerText = formatarMoeda(total);
    }
}

function mostrarMensagemProdutos(mensagem) {
    const lista = document.getElementById('lista-produtos');

    lista.innerHTML = `
        <div class="mensagem-produtos">
            ${mensagem}
        </div>
    `;
}

function mostrarAvisoIndisponivel() {
    alert('produto indisponivel');
}

function mostrarAvisoProduto(mensagem) {
    let aviso = document.querySelector('.aviso-produto-adicionado');

    if (!aviso) {
        aviso = document.createElement('div');
        aviso.classList.add('aviso-produto-adicionado');
        document.body.appendChild(aviso);
    }

    aviso.innerText = mensagem;
    aviso.classList.add('mostrar');

    setTimeout(function () {
        aviso.classList.remove('mostrar');
    }, 1600);
}

function iniciarControleInatividade() {
    ['click', 'touchstart', 'mousemove', 'keydown'].forEach(function (evento) {
        document.addEventListener(evento, reiniciarTempoInatividade);
    });

    reiniciarTempoInatividade();
}

function reiniciarTempoInatividade() {
    clearTimeout(timerInatividade);

    timerInatividade = setTimeout(function () {
        localStorage.removeItem('carrinho');
        window.location.href = BASE_URL + '/inicio';
    }, 60000);
}

function formatarMoeda(valor) {
    return Number(valor).toFixed(2).replace('.', ',');
}
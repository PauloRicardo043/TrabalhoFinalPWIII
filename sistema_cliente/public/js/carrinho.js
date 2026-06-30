let produtosEstoque = [];

document.addEventListener('DOMContentLoaded', function () {
    garantirTotemSelecionado();
    carregarProdutosEstoque();
    mostrarCarrinho();
});

function carregarProdutosEstoque() {
    fetch(BASE_URL + '/api/produtos', {
        headers: {
            'apiKey': API_KEY
        }
    })
        .then(response => response.json())
        .then(resposta => {
            if (Array.isArray(resposta)) {
                produtosEstoque = resposta;
            } else if (Array.isArray(resposta.produtos)) {
                produtosEstoque = resposta.produtos;
            } else {
                produtosEstoque = [];
            }
        })
        .catch(function () {
            produtosEstoque = [];
        });

        
}

function obterNumeroTotem() {
    let numeroTotem = sessionStorage.getItem('numero_totem');

    if (!numeroTotem) {
        numeroTotem = localStorage.getItem('numero_totem_atual');
    }

    if (numeroTotem) {
        sessionStorage.setItem('numero_totem', numeroTotem);
        localStorage.setItem('numero_totem_atual', numeroTotem);
    }

    return numeroTotem;
}

function garantirTotemSelecionado() {
    const numeroTotem = obterNumeroTotem();

    if (!numeroTotem) {
        alert('Totem não identificado. Selecione o número do totem.');
        localStorage.removeItem('carrinho');
        window.location.href = BASE_URL + '/';
        return;
    }

    console.log('Totem selecionado no carrinho:', numeroTotem);
}

function mostrarCarrinho() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    const lista = document.getElementById('itens-carrinho');
    const campoTotal = document.getElementById('valor-total-carrinho');

    lista.innerHTML = '';

    if (carrinho.length === 0) {
        lista.innerHTML = `
            <div class="carrinho-vazio">
                Nenhum produto adicionado.
            </div>
        `;

        campoTotal.innerText = '00,00';
        return;
    }

    let total = 0;

    carrinho.forEach(function (item) {
        const subtotal = Number(item.preco) * Number(item.quantidade);

        total += subtotal;

        const linha = document.createElement('div');
        linha.classList.add('item-carrinho');

        linha.innerHTML = `
            <div class="item-produto-simples">
                <strong>${item.nome}</strong>
                <p>R$ ${formatarMoeda(item.preco)}</p>
            </div>

            <div class="controles-quantidade">
                <button type="button" onclick="diminuirQuantidade(${item.id})">-</button>

                <span>${item.quantidade}</span>

                <button type="button" onclick="aumentarQuantidade(${item.id})">+</button>

                <button type="button" class="botao-remover-item" onclick="removerItem(${item.id})">
                    Excluir
                </button>
            </div>
        `;

        lista.appendChild(linha);
    });

    campoTotal.innerText = formatarMoeda(total);
}

function aumentarQuantidade(idProduto) {
    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
    const produto = produtosEstoque.find(function (item) {
        return Number(item.id) === Number(idProduto);
    });

    if (!produto) {
        return;
    }

    const estoqueDisponivel = Number(produto.disponivel ?? produto.estoque ?? 0);

    carrinho = carrinho.map(function (item) {
        if (Number(item.id) === Number(idProduto) && Number(item.quantidade) < estoqueDisponivel) {
            item.quantidade++;
        }

        return item;
    });

    localStorage.setItem('carrinho', JSON.stringify(carrinho));

    mostrarCarrinho();
}

function diminuirQuantidade(idProduto) {
    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    carrinho = carrinho.map(function (item) {
        if (Number(item.id) === Number(idProduto) && Number(item.quantidade) > 1) {
            item.quantidade--;
        }

        return item;
    });

    localStorage.setItem('carrinho', JSON.stringify(carrinho));

    mostrarCarrinho();
}

function removerItem(idProduto) {
    let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    carrinho = carrinho.filter(function (item) {
        return Number(item.id) !== Number(idProduto);
    });

    localStorage.setItem('carrinho', JSON.stringify(carrinho));

    mostrarCarrinho();
}

function cancelarPedido() {
    localStorage.removeItem('carrinho');

    window.location.href = BASE_URL + '/pedido/produtos';
}

function confirmarPedido() {
    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    if (carrinho.length === 0) {
        alert('Adicione pelo menos um produto ao carrinho.');
        return;
    }

    const numeroTotem = obterNumeroTotem();

    if (!numeroTotem) {
        alert('Totem não identificado. Selecione o número do totem.');
        localStorage.removeItem('carrinho');
        window.location.href = BASE_URL + '/';
        return;
    }

    const produtosPedido = carrinho.map(function (item) {
        return {
            id_produto: item.id,
            quantidade: item.quantidade
        };
    });

    const dadosPedido = {
        numero_totem: Number(numeroTotem),
        produtos: produtosPedido
    };

    console.log('Dados enviados para checkout:', dadosPedido);

    fetch(BASE_URL + '/api/checkout', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'apiKey': API_KEY
        },
        body: JSON.stringify(dadosPedido)
    })
        .then(response => response.json())
        .then(resposta => {
            console.log('Resposta checkout:', resposta);

            if (!resposta.status) {
                alert(resposta.message || 'Não foi possível finalizar o pedido.');
                return;
            }

            localStorage.removeItem('carrinho');
            sessionStorage.removeItem('numero_totem');
            localStorage.removeItem('numero_totem_atual');

            setTimeout(function () {
                window.location.href = BASE_URL + '/pedido/nota/' + resposta.id_pedido;
            }, 100);
        })
        .catch(error => {
            console.error('Erro ao enviar pedido:', error);
            alert('Erro ao enviar o pedido.');
        });
}

function formatarMoeda(valor) {
    return Number(valor).toFixed(2).replace('.', ',');
}
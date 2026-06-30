document.addEventListener('DOMContentLoaded', function () {
    carregarNota();
    setTimeout(function () {
        localStorage.removeItem('carrinho');
        sessionStorage.removeItem('numero_totem');
        localStorage.removeItem('numero_totem_atual');
        window.location.href = BASE_URL + '/inicio';
    }, 10000);
});

function carregarNota() {
    fetch(BASE_URL + '/api/pedido/' + ID_PEDIDO, {
        headers: {
            'apiKey': API_KEY
        }
    })
        .then(response => response.json())
        .then(resposta => {
            if (!resposta.status) {
                mostrarErroNota(resposta.message || 'Pedido não encontrado.');
                return;
            }

            montarNota(resposta.itens || []);
        })
        .catch(() => {
            mostrarErroNota('Erro ao carregar o pedido.');
        });
}

function montarNota(itens) {
    const area = document.getElementById('itens-nota');
    const totalCampo = document.getElementById('total-nota');

    area.innerHTML = '';

    let total = 0;

    itens.forEach(item => {
        const nome = item.nome || item.nome_produto || 'Produto';
        const quantidade = Number(item.quantidade);
        const preco = Number(item.preco_unitario);
        const subtotal = quantidade * preco;

        total += subtotal;

        const linha = document.createElement('div');
        linha.className = 'nota-linha';

        linha.innerHTML = `
            <span>${quantidade}x ${nome}</span>
            <strong>R$ ${formatarMoeda(subtotal)}</strong>
        `;

        area.appendChild(linha);
    });

    totalCampo.innerText = formatarMoeda(total);
}

function mostrarErroNota(mensagem) {
    document.getElementById('itens-nota').innerHTML = `
        <p class="nota-vazia">${mensagem}</p>
    `;

    document.getElementById('total-nota').innerText = '00,00';
}

function formatarMoeda(valor) {
    return Number(valor).toFixed(2).replace('.', ',');
}
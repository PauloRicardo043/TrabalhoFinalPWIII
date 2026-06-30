let intervalo = null;
let finalizacaoAgendada = false;

document.addEventListener('DOMContentLoaded', function () {
    consultarPedido();

    intervalo = setInterval(() => {
        consultarPedido();
    }, 5000);
});

function consultarPedido() {
    fetch(BASE_URL + '/api/pedido/' + ID_PEDIDO, {
        headers: {
            'apiKey': API_KEY
        }
    })
        .then(response => response.json())
        .then(resposta => {
            if (!resposta.status) {
                atualizarStatus('erro', resposta.message || 'Pedido não encontrado.');
                return;
            }

            const pedido = resposta.pedido || {};
            const status = pedido.status || 'recebido';

            atualizarStatus(status);

            if (status === 'finalizado') {
                pedidoFinalizado();
            }
        })
        .catch(() => {
            atualizarStatus('erro', 'Erro ao atualizar pedido.');
        });
}

function atualizarStatus(status, mensagemErro = '') {
    const textoStatus = document.getElementById('status-pedido');

    const recebido = document.getElementById('etapa-recebido');
    const preparo = document.getElementById('etapa-preparo');
    const finalizado = document.getElementById('etapa-finalizado');

    recebido.classList.remove('ativo');
    preparo.classList.remove('ativo');
    finalizado.classList.remove('ativo');

    if (status === 'recebido' || status === 'novo' || status === 'pendente') {
        textoStatus.innerText = 'Pedido recebido';
        recebido.classList.add('ativo');
        return;
    }

    if (status === 'preparo' || status === 'em_preparo') {
        textoStatus.innerText = 'Em preparo';
        recebido.classList.add('ativo');
        preparo.classList.add('ativo');
        return;
    }

    if (status === 'finalizado') {
        textoStatus.innerText = 'Finalizado';
        recebido.classList.add('ativo');
        preparo.classList.add('ativo');
        finalizado.classList.add('ativo');
        return;
    }

    if (status === 'erro') {
        textoStatus.innerText = mensagemErro;
        return;
    }

    textoStatus.innerText = status;
}

function pedidoFinalizado() {
    if (finalizacaoAgendada) {
        return;
    }

    finalizacaoAgendada = true;

    clearInterval(intervalo);

    document.getElementById('mensagem-finalizado').classList.remove('d-none');

    setTimeout(() => {
        window.location.href = BASE_URL + '/inicio';
    }, 10000);
}
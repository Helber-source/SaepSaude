const state = {
    usuario: null,
    empresa: null,
    totais: { atividades: 0, calorias: 0 },
    filtro: null,
    pagina: 1,
    totalPaginas: 1,
};

document.addEventListener('DOMContentLoaded', () => {
    carregarPerfil();
    carregarAtividades();
    configurarFiltros();
    configurarLogin();
    configurarFormularioAtividade();
    configurarCadastroUsuario();
});

function carregarPerfil() {
    fetch('api/profile.php')
        .then((response) => response.json())
        .then((data) => {
            state.empresa = data.empresa;
            state.usuario = data.usuario;
            state.totais = data.totais;
            atualizarPerfil();
        });
}

function atualizarPerfil() {
    const empresaLogo = document.querySelector('.profile-header img');
    const empresaNome = document.querySelector('.profile-header h1');
    empresaLogo.src = `assets/images/${state.empresa.imagem}`;
    empresaLogo.alt = state.empresa.nome;
    empresaNome.textContent = state.empresa.nome;

    const usuarioFoto = document.querySelector('.user-info img');
    const usuarioNome = document.querySelector('.user-info h2');
    const totalAtividades = document.querySelector('[data-total-atividades]');
    const totalCalorias = document.querySelector('[data-total-calorias]');
    const botaoAtividade = document.querySelector('#botao-atividade');
    const botaoLogin = document.querySelector('#botao-login');
    const cadastroWrapper = document.querySelector('#registration-wrapper');

    if (state.usuario) {
        usuarioFoto.src = `assets/images/${state.usuario.imagem}`;
        usuarioNome.textContent = state.usuario.nome;
        totalAtividades.textContent = state.totais.atividades;
        totalCalorias.textContent = state.totais.calorias;
        botaoAtividade.classList.remove('disabled');
        botaoLogin.textContent = 'Logout';
        botaoLogin.dataset.action = 'logout';
        if (cadastroWrapper) {
            cadastroWrapper.classList.add('hidden');
        }
    } else {
        usuarioFoto.src = `assets/images/${state.empresa.imagem}`;
        usuarioNome.textContent = 'Faça login para ver suas atividades';
        totalAtividades.textContent = '0';
        totalCalorias.textContent = '0';
        botaoAtividade.classList.add('disabled');
        botaoLogin.textContent = 'Login';
        botaoLogin.dataset.action = 'login';
        document.querySelector('#creation-wrapper').classList.add('hidden');
        if (cadastroWrapper) {
            cadastroWrapper.classList.remove('hidden');
        }
    }
}

function carregarAtividades(page = 1) {
    const params = new URLSearchParams();
    params.set('page', page);
    if (state.filtro) {
        params.set('tipo', state.filtro);
    }

    fetch(`api/activities.php?${params.toString()}`)
        .then((response) => response.json())
        .then((data) => {
            state.pagina = data.pagination.current_page;
            state.totalPaginas = data.pagination.total_pages;
            renderizarAtividades(data.data);
            renderizarPaginacao();
        });
}

function configurarFiltros() {
    document.querySelectorAll('.filters button').forEach((button) => {
        button.addEventListener('click', () => {
            const valor = button.dataset.filter;
            if (state.filtro === valor) {
                state.filtro = null;
            } else {
                state.filtro = valor;
            }

            document.querySelectorAll('.filters button').forEach((btn) => btn.classList.remove('active'));
            if (state.filtro) {
                button.classList.add('active');
            }

            carregarAtividades(1);
        });
    });
}

function renderizarAtividades(atividades) {
    const container = document.querySelector('.activity-list');
    container.innerHTML = '';

    atividades.forEach((atividade) => {
        const card = document.createElement('article');
        card.className = 'activity-card';
        card.innerHTML = `
            <div class="activity-header">${atividade.tipo_atividade}</div>
            <div class="activity-user">
                <img src="assets/images/${atividade.usuario.imagem}" alt="${atividade.usuario.nome}">
                <div>
                    <strong>${atividade.usuario.nome}</strong>
                    <p>@${atividade.usuario.nome_usuario}</p>
                </div>
            </div>
            <div class="activity-details">
                <div><strong>Distância</strong><p>${atividade.distancia_km} km</p></div>
                <div><strong>Duração</strong><p>${atividade.duracao_horas} h</p></div>
                <div><strong>Calorias</strong><p>${atividade.quantidade_calorias}</p></div>
                <div><strong>Data</strong><p>${formatarData(atividade.created_at)}</p></div>
            </div>
            <div class="activity-social">
                <button data-like="${atividade.id}">
                    <img src="assets/icons/${atividade.liked ? 'coracao-vermelho.svg' : 'coracao.svg'}" alt="Curtir">
                    <span>${atividade.total_likes}</span>
                </button>
                <button data-comment="${atividade.id}">
                    <img src="assets/icons/comentario.svg" alt="Comentários">
                    <span>${atividade.total_comentarios}</span>
                </button>
            </div>
        `;

        container.appendChild(card);
    });

    container.querySelectorAll('button[data-like]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!state.usuario) {
                abrirModalLogin();
                return;
            }
            const atividadeId = Number(button.dataset.like);
            fetch('api/likes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ atividade_id: atividadeId }),
            })
                .then((response) => response.json())
                .then((data) => {
                    const img = button.querySelector('img');
                    img.src = `assets/icons/${data.liked ? 'coracao-vermelho.svg' : 'coracao.svg'}`;
                    button.querySelector('span').textContent = data.total_likes;
                });
        });
    });

    container.querySelectorAll('button[data-comment]').forEach((button) => {
        button.addEventListener('click', () => {
            const atividadeId = Number(button.dataset.comment);
            const card = button.closest('.activity-card');
            let commentsSection = card.querySelector('.comments-section');

            if (commentsSection) {
                commentsSection.remove();
                return;
            }

            commentsSection = document.createElement('div');
            commentsSection.className = 'comments-section';
            commentsSection.innerHTML = `
                <div class="comments-list" data-comments-list></div>
                <div class="comment-form">
                    <input type="text" placeholder="Escrever um comentário..." maxlength="500">
                    <button type="button"><img src="assets/icons/send.svg" alt="Enviar"></button>
                </div>
                <p class="error-text hidden">não é possível enviar um comentário vazio</p>
            `;

            card.appendChild(commentsSection);
            carregarComentarios(atividadeId, commentsSection.querySelector('[data-comments-list]'));
            const commentButton = commentsSection.querySelector('button');
            const commentInput = commentsSection.querySelector('input');
            commentButton.addEventListener('click', () => {
                enviarComentario(atividadeId, commentsSection);
            });
            commentInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    enviarComentario(atividadeId, commentsSection);
                }
            });
        });
    });
}

function carregarComentarios(atividadeId, container) {
    fetch(`api/comments.php?atividade_id=${atividadeId}`)
        .then((response) => response.json())
        .then((data) => {
            container.innerHTML = '';
            data.data.forEach((comentario) => {
                const item = document.createElement('div');
                item.className = 'comment-item';
                item.innerHTML = `
                    <img src="assets/images/${comentario.imagem}" alt="${comentario.nome}">
                    <div>
                        <strong>${comentario.nome}</strong>
                        <p>${comentario.texto}</p>
                        <small>${formatarData(comentario.created_at)}</small>
                    </div>
                `;
                container.appendChild(item);
            });
        });
}

function enviarComentario(atividadeId, section) {
    if (!state.usuario) {
        abrirModalLogin();
        return;
    }

    const input = section.querySelector('input');
    const erro = section.querySelector('.error-text');
    const texto = input.value.trim();

    if (texto.length <= 2) {
        erro.classList.remove('hidden');
        return;
    }

    erro.classList.add('hidden');

    fetch('api/comments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ atividade_id: atividadeId, texto }),
    })
        .then((response) => response.json())
        .then(() => {
            input.value = '';
            carregarAtividades(state.pagina);
        });
}

function renderizarPaginacao() {
    const pagination = document.querySelector('.pagination');
    pagination.innerHTML = '';

    for (let page = 1; page <= state.totalPaginas; page += 1) {
        const button = document.createElement('button');
        button.textContent = page;
        if (page === state.pagina) {
            button.disabled = true;
        }
        button.addEventListener('click', () => carregarAtividades(page));
        pagination.appendChild(button);
    }
}

function configurarLogin() {
    const botaoLogin = document.querySelector('#botao-login');
    const botaoAtividade = document.querySelector('#botao-atividade');

    botaoLogin.addEventListener('click', () => {
        if (botaoLogin.dataset.action === 'logout') {
            fetch('api/logout.php')
                .then(() => {
                    state.usuario = null;
                    carregarPerfil();
                    carregarAtividades(1);
                });
        } else {
            abrirModalLogin();
        }
    });

    botaoAtividade.addEventListener('click', () => {
        if (!state.usuario) {
            return;
        }
        botaoAtividade.classList.toggle('active');
        document.querySelector('#creation-wrapper').classList.toggle('hidden');
    });
}

function abrirModalLogin() {
    document.querySelector('#login-modal').classList.remove('hidden');
}

function fecharModalLogin() {
    document.querySelector('#login-modal').classList.add('hidden');
    const form = document.querySelector('#login-form');
    form.reset();
    form.querySelectorAll('.error-text').forEach((span) => {
        span.textContent = '';
    });
}

function configurarFormularioAtividade() {
    const form = document.querySelector('#atividade-form');
    const cancelLogin = document.querySelector('#login-cancel');
    const closeModal = document.querySelector('.modal-close');

    document.querySelector('#login-form').addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(event.target);
        const payload = Object.fromEntries(formData.entries());
        fetch('api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
            .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                limparErros('#login-form');
                if (!ok) {
                    aplicarErros('#login-form', data.errors || {});
                    return;
                }
                state.usuario = data.usuario;
                fecharModalLogin();
                carregarPerfil();
                carregarAtividades(1);
            });
    });

    cancelLogin.addEventListener('click', fecharModalLogin);
    closeModal.addEventListener('click', fecharModalLogin);

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());

        fetch('api/activities.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
            .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                limparErros('#atividade-form');
                if (!ok) {
                    aplicarErros('#atividade-form', data.errors || {});
                    return;
                }
                form.reset();
                document.querySelector('#botao-atividade').classList.remove('active');
                document.querySelector('#creation-wrapper').classList.add('hidden');
                carregarPerfil();
                carregarAtividades(1);
            });
    });
}

function configurarCadastroUsuario() {
    const form = document.querySelector('#cadastro-form');
    if (!form) {
        return;
    }
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());

        fetch('api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
            .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                limparErros('#cadastro-form');
                if (!ok) {
                    aplicarErros('#cadastro-form', data.errors || {});
                    return;
                }
                form.reset();
                state.usuario = data.usuario;
                carregarPerfil();
                carregarAtividades(1);
            });
    });
}

function limparErros(selector) {
    const form = document.querySelector(selector);
    form.querySelectorAll('.error-text').forEach((span) => {
        span.textContent = '';
    });
    form.querySelectorAll('.error').forEach((input) => input.classList.remove('error'));
}

function aplicarErros(selector, errors) {
    const form = document.querySelector(selector);
    Object.entries(errors).forEach(([field, message]) => {
        const input = form.querySelector(`[name="${field}"]`);
        const errorSpan = form.querySelector(`[data-error="${field}"]`);
        if (input) {
            input.classList.add('error');
        }
        if (errorSpan) {
            errorSpan.textContent = message;
        }
    });
}

function formatarData(dataBruta) {
    const date = new Date(dataBruta);
    const dia = String(date.getDate()).padStart(2, '0');
    const mes = String(date.getMonth() + 1).padStart(2, '0');
    const ano = String(date.getFullYear()).slice(-2);
    return `${dia}/${mes}/${ano}`;
}


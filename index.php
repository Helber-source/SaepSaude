<?php
require_once __DIR__ . '/config/config.php';
ensure_session_started();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAEPSaúde - Rotinas de Atividades</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <aside class="profile">
        <div>
            <header class="profile-header">
                <img src="assets/images/SAEPSaude.png" alt="SAEPSaúde logo">
                <h1>SAEPSaúde</h1>
            </header>
            <section class="user-info">
                <img src="assets/images/SAEPSaude.png" alt="Usuário">
                <h2>Faça login para ver suas atividades</h2>
                <div class="user-stats">
                    <div>
                        <p>Total Atividades</p>
                        <strong data-total-atividades>0</strong>
                    </div>
                    <div>
                        <p>Total Calorias</p>
                        <strong data-total-calorias>0</strong>
                    </div>
                </div>
            </section>
            <div class="profile-actions">
                <button id="botao-atividade" class="disabled" type="button">Atividade</button>
            </div>
        </div>
        <footer class="profile-footer">
            <div>
                <strong>SAEPSaúde</strong>
                <p>Copyright-2024</p>
            </div>
            <div class="social-icons">
                <img src="assets/icons/instagram.svg" alt="Instagram">
                <img src="assets/icons/twitter.svg" alt="Twitter">
                <img src="assets/icons/tiktok.svg" alt="TikTok">
            </div>
        </footer>
    </aside>

    <main class="app">
        <header class="app-header">
            <button id="botao-login" data-action="login" type="button">Login</button>
        </header>

        <section id="registration-wrapper" class="registration-form">
            <h2>Cadastre-se</h2>
            <form id="cadastro-form">
                <label>
                    <span>Nome completo</span>
                    <input type="text" name="nome" placeholder="Ex.: Maria Souza">
                    <span class="error-text" data-error="nome"></span>
                </label>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" placeholder="Ex.: maria@email.com">
                    <span class="error-text" data-error="email"></span>
                </label>
                <label>
                    <span>Nome de usuário</span>
                    <input type="text" name="nome_usuario" placeholder="Ex.: mariafit">
                    <span class="error-text" data-error="nome_usuario"></span>
                </label>
                <label>
                    <span>Senha</span>
                    <input type="password" name="senha" placeholder="Mínimo 6 caracteres" autocomplete="new-password">
                    <span class="error-text" data-error="senha"></span>
                </label>
                <label>
                    <span>Foto de perfil</span>
                    <select name="imagem">
                        <option value="">Selecione uma imagem</option>
                        <option value="usuario01.jpg">Usuário 01</option>
                        <option value="usuario02.jpg">Usuário 02</option>
                        <option value="usuario03.jpg">Usuário 03</option>
                        <option value="SAEPSaude.png">SAEPSaúde</option>
                    </select>
                    <span class="error-text" data-error="imagem"></span>
                </label>
                <button type="submit">Cadastrar</button>
            </form>
        </section>

        <section id="creation-wrapper" class="creation-form hidden">
            <h2>Crie sua atividade</h2>
            <form id="atividade-form">
                <label>
                    <span>Tipo da atividade</span>
                    <select name="tipo_atividade">
                        <option value="">Tipo de atividade</option>
                        <option value="corrida">Corrida</option>
                        <option value="caminhada">Caminhada</option>
                        <option value="trilha">Trilha</option>
                    </select>
                    <span class="error-text" data-error="tipo_atividade"></span>
                </label>
                <label>
                    <span>Distância percorrida (m)</span>
                    <input type="number" name="distancia_percorrida" placeholder="Ex.: 5000">
                    <span class="error-text" data-error="distancia_percorrida"></span>
                </label>
                <label>
                    <span>Duração da atividade (min)</span>
                    <input type="number" name="duracao_atividade" placeholder="Ex.: 45">
                    <span class="error-text" data-error="duracao_atividade"></span>
                </label>
                <label>
                    <span>Quantidade de calorias</span>
                    <input type="number" name="quantidade_calorias" placeholder="Ex.: 350">
                    <span class="error-text" data-error="quantidade_calorias"></span>
                </label>
                <button type="submit">Criar Atividade</button>
            </form>
        </section>

        <section class="filters">
            <button type="button" data-filter="corrida">Corrida</button>
            <button type="button" data-filter="caminhada">Caminhada</button>
            <button type="button" data-filter="trilha">Trilha</button>
        </section>

        <section class="activity-list"></section>

        <div class="pagination"></div>
    </main>

    <div id="login-modal" class="modal-overlay hidden">
        <div class="modal">
            <button class="modal-close" type="button">
                <img src="assets/icons/x.svg" alt="Fechar">
            </button>
            <h2>Login</h2>
            <form id="login-form">
                <label>
                    <input type="text" name="nome_usuario" placeholder="Nome do usuário">
                    <span class="error-text" data-error="nome_usuario"></span>
                </label>
                <label>
                    <input type="password" name="senha" placeholder="Senha">
                    <span class="error-text" data-error="senha"></span>
                </label>
                <div class="modal-actions">
                    <button type="button" class="cancel" id="login-cancel">Cancelar</button>
                    <button type="submit" class="confirm">Login</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js" defer></script>
</body>

</html>


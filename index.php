<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Aplicativo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <aside>
            <h2>🚀 Minha Agenda</h2>
            <nav>
                <a onclick="mostrarTela('inicio')">🏠 Início</a>
                <a onclick="mostrarTela('tarefas')">📋 Tarefas</a>
                <a onclick="mostrarTela('config')">⚙ Configuração</a>
                <a href="php/logout.php" style="color: #ff4d4d;">🚪 Sair (<?= $_SESSION['usuario_nome'] ?>)</a>
            </nav>
        </aside>

        <section class="conteudo">
            <!-- Tela Inicial -->
            <div id="inicio" class="tela ativa">
                <div class="inicio-card">
                    <div class="texto-inicio">
                        <h1>🚀 Minha Agenda Digital</h1>
                        <h2>Organize suas tarefas de forma inteligente</h2>
                        <p>
                            Este aplicativo foi desenvolvido utilizando HTML, CSS e JavaScript.
                            O objetivo é criar uma ferramenta simples para cadastrar, acompanhar e organizar tarefas do dia a dia.
                        </p>
                        <ul>
                            <li>✔ Cadastro de tarefas</li>
                            <li>✔ Interface Dashboard</li>
                            <li>✔ Tema claro e escuro</li>
                            <li>✔ Armazenamento no navegador</li>
                        </ul>
                        <a href="https://developer.mozilla.org/pt-BR/" target="_blank">
                            🌐 Aprender mais sobre desenvolvimento Web
                        </a>
                    </div>
                    <br>
                    <div class="imagem-inicio">
                        <img src="jpg/programacao.png" alt="Programação Web" class="imagem-centro">
                    </div>
                </div>
            </div>

            <!-- Tela Tarefas -->
            <div id="tarefas" class="tela">
                <h1>📋 Minhas tarefas</h1>
                <form action="php/salvar.php" method="POST">
                    <input type="text" name="tarefa" placeholder="Digite uma tarefa..." required autocomplete="off">
                    <button type="submit">🚀 Adicionar tarefa</button>
                </form>

                <ul id="listaTarefas"></ul>
                <p id="contador">Total de tarefas: 0</p>
            </div>

            <!-- Tela Configuração -->
            <div id="config" class="tela">
                <h1>⚙ Configuração</h1>
                <label for="tema">Tema:</label>
                <select id="tema" onchange="alterarTema()">
                    <option value="claro">☀️ Claro</option>
                    <option value="escuro">🌙 Escuro</option>
                </select>
            </div>
        </section>
    </div>

    <footer>
    Desenvolvido por Emanuel
</footer>

    <script src="js/script.js"></script>
</body>
</html>
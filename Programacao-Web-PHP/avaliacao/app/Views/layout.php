<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Meu Projeto' ?></title>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/layout.css"> 
</head>
<body>

    <nav>
        <div class="nav-left">
            <a href="/Programacao-Web-PHP/avaliacao/">
                <img src="/Programacao-Web-PHP/avaliacao/assets/img/logo.png" alt="Logo">
            </a>
            <span class="separator">|</span>
            <a href="/Programacao-Web-PHP/avaliacao/produtos">Produtos</a>
            <a href="/Programacao-Web-PHP/avaliacao/categorias">Categorias</a>
            <a href="/Programacao-Web-PHP/avaliacao/vendas">Vendas</a>
        </div>

        <div class="nav-right">
            <button id="userButton">
                <?= $_SESSION['usuario']['nome'] ?? 'Usuário' ?>
                <span style="font-size: 0.8em;">▼</span>
            </button>

            <div class="dropdown" id="userDropdown">
                <div class="card-box">
                    <div>
                        <label>Nome:</label>
                        <span><?= $_SESSION['usuario']['nome'] ?? 'Usuário' ?></span>
                    </div>
                    <div>
                        <label>E-Mail:</label>
                        <span><?= $_SESSION['usuario']['email'] ?? 'email@exemplo.com' ?></span>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <a href="/Programacao-Web-PHP/avaliacao/usuarios/logout">Sair</a>
            </div>
        </div>
    </nav>

    <main>
        <?= $content ?? '' ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Meu Projeto - Programação Web PHP. Todos os direitos reservados.
    </footer>

    <script>
        const userButton = document.getElementById('userButton');
        const userDropdown = document.getElementById('userDropdown');

        // Abre/fecha dropdown ao clicar no botão
        userButton.addEventListener('click', (e) => {
            e.stopPropagation(); // impede de fechar imediatamente
            userDropdown.classList.toggle('show');
        });

        // Fecha dropdown ao clicar fora
        document.addEventListener('click', (e) => {
            if (!userDropdown.contains(e.target) && !userButton.contains(e.target)) {
                userDropdown.classList.remove('show');
            }
        });
    </script>

</body>
</html>

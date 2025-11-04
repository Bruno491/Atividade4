<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Login' ?></title>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/login.css">

</head>
<body>
    <div class="login-container">
        
        <h2>Faça seu login<span>.</span></h2>
        
        <form action="/Programacao-Web-PHP/avaliacao/usuarios/autenticar" method="POST">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="email@dominio.com" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="********" required>
            </div>
            
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
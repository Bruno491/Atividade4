<?php
namespace App\Controllers;

use App\Views\Render;
use App\Services\UsuarioService;
use App\Config\Auth;

class UsuarioController {

    public function loginForm(): string {
        if (Auth::check()) { // se já estiver logado
            header("Location: /Programacao-Web-PHP/avaliacao/");
            exit;
        }

        $title = "Login";
        return (new Render())->renderSimples('usuarios/login', compact('title'));
    }

    public function autenticar() {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        $usuarioService = new UsuarioService();
        $usuario = $usuarioService->autenticar($email, $senha);

        if ($usuario) {
            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email']
            ];
            header("Location: /Programacao-Web-PHP/avaliacao/");
            exit;
        } else {
            echo "<p>Usuário ou senha inválidos!</p>";
            echo "<a href='/Programacao-Web-PHP/avaliacao/usuarios/login'>Tentar novamente</a>";
        }
    }

    public function logout() {
        Auth::logout();
        header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
        exit;
    }
}
?>

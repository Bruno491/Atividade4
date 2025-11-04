<?php
namespace App\Controllers;

use App\Views\Render;
use App\Config\Auth;

class HomeController {

    public function index(): string {
        if (!Auth::check()) { // se não estiver logado
            header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
            exit;
        }

        $title = "Home";
        (new Render())->render('home/home', compact('title'));
        exit;       
    }
}
?>

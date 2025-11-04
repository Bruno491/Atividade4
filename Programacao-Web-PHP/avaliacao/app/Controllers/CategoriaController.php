<?php
namespace App\Controllers;

use App\Views\Render;
use App\Services\CategoriaService;
use App\Config\Auth;

class CategoriaController{

    //Funções de Views
    public function index(): string{
        if (!Auth::check()) {
            header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
            exit;
        }

        $busca = $_GET['busca'] ?? ''; 

        $categoriaService = new CategoriaService();
        $title = "Categorias";

        $categorias = $categoriaService->list(null, $busca); 

        (new Render())->render('categorias/index', compact('title', "categorias", "busca"));
        exit;
    }

    public function criar(): string{

        if (!Auth::check()) {
            header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
            exit;
        }

        $title = "Criar Categorias";
        $categoria = null;

        if (isset($_GET['id'])) {
            $categoriaService = new CategoriaService();
            $id = (int) $_GET['id'];
            $categoria = $categoriaService->list($id);
            $title = "Editar Categoria";
        }
        (new Render())->render('categorias/criar', compact('title', 'categoria'));
        exit;
    }

    public function ver(int $id): string{

        if (!Auth::check()) {
            header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
            exit;
        }

        $categoriaService = new CategoriaService();
        $title = "Ver Categorias";
        $categoria = $categoriaService->list($id);
        (new Render())->render('categorias/ver', compact('title', 'categoria'));
        exit;
    }

    //Funções de APIs
    public function list(){
        $categoriaService = new CategoriaService();
        return $categoriaService->list();
    }

    public function create(){
        if(isset($_POST['nome'])){
            $categoriaService = new CategoriaService();
            $nome = $_POST['nome'];
            $categoriaService->create($nome);
        }
    }

    public function delete(int $id){
        $categoriaService = new CategoriaService();
        $categoriaService->delete($id);
    }

    public function update(){
        if(isset($_POST['nome'])){
            $categoriaService = new CategoriaService();
            $id = $_POST['id'];
            $nome = $_POST['nome'];
            $categoriaService->update($id, $nome);
        }
    }
}
?>

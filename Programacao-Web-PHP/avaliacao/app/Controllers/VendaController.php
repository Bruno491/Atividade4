<?php
namespace App\Controllers;

use App\Views\Render;
use App\Services\VendaService;
use App\Services\ItemVendaService;
use App\Services\ProdutoService;
use App\Config\Auth;

class VendaController {

    //Funções de Views
    public function index(): string {
        if (!Auth::check()) {
                header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
                exit;
            }
        $vendaService = new VendaService();
        $title = "Vendas";
        $vendas = $vendaService->list();
        (new Render())->render('vendas/index', compact('title', 'vendas'));
        exit;
    }

    public function criar(): string {
        if (!Auth::check()) {
                header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
                exit;
            }
        $title = "Criar Venda";
        $venda = null;

        if (isset($_GET['id'])) {
            $vendaService = new VendaService();
            $id = (int) $_GET['id'];
            $venda = $vendaService->list($id);
            $title = "Editar Venda";
        }

        $produtoService = new ProdutoService();
        $produtos = $produtoService->list(); // lista de produtos disponíveis

        (new Render())->render('vendas/criar', compact('title', 'venda', 'produtos'));
        exit;
    }

    public function ver(int $id): string {
        if (!Auth::check()) {
                header("Location: /Programacao-Web-PHP/avaliacao/usuarios/login");
                exit;
            }
        $vendaService = new VendaService();
        $itemVendaService = new ItemVendaService();
        $title = "Ver Venda";
        $venda = $vendaService->list($id);
        $itens = $itemVendaService->listPorVenda($id);
        (new Render())->render('vendas/ver', compact('title', 'venda', 'itens'));
        exit;
    }

    //Funções de APIs
    public function list() {
        $vendaService = new VendaService();
        return $vendaService->list();
    }

    public function create() {
        $vendaService = new VendaService();
        $idVenda = $vendaService->create();

        // Se vier produtos no POST, adiciona itens
        if (isset($_POST['produtos']) && is_array($_POST['produtos'])) {
            $itemVendaService = new ItemVendaService();
        
            foreach ($_POST['produtos'] as $produto) {
                // Só processa se o produto estiver marcado (checkbox enviado)
                if (!isset($produto['produto_id'])) {
                    continue;
                }
        
                $produto_id = (int) $produto['produto_id'];
                $quantidade = isset($produto['quantidade']) ? (int) $produto['quantidade'] : 1;
                $valor_unitario = isset($produto['valor_unitario']) ? (float) $produto['valor_unitario'] : 0;
        
                // Evita inserir itens com produto inválido
                if ($produto_id > 0 && $quantidade > 0) {
                    $itemVendaService->create($idVenda, $produto_id, $quantidade, $valor_unitario);
                }
            }
        }
        
    }

    public function delete(int $id) {
        if (isset($_POST['id'])) {
            $vendaService = new VendaService();
            $vendaService->delete($id);
        }
    }

    public function update() {
        if (isset($_POST['id'])) {
            $vendaService = new VendaService();
            $id = (int) $_POST['id'];
            $novaData = $_POST['data_venda'] ?? date('Y-m-d H:i:s');
            $vendaService->update($id, $novaData);

            // Atualização de itens (se existir)
            if (isset($_POST['produtos']) && is_array($_POST['produtos'])) {
                $itemVendaService = new ItemVendaService();
            
                foreach ($_POST['produtos'] as $produto) {
                    // Só processa se o produto estiver marcado (checkbox enviado)
                    if (!isset($produto['produto_id'])) {
                        continue;
                    }
            
                    $produto_id = (int) $produto['produto_id'];
                    $quantidade = isset($produto['quantidade']) ? (int) $produto['quantidade'] : 1;
                    $valor_unitario = isset($produto['valor_unitario']) ? (float) $produto['valor_unitario'] : 0;
            
                    // Evita inserir itens com produto inválido
                    if ($produto_id > 0 && $quantidade > 0) {
                        $itemVendaService->create($idVenda, $produto_id, $quantidade, $valor_unitario);
                    }
                }
            }
            
        }
    }
}
?>

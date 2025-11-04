<?php
namespace App\Services;

use App\Config\Database;
use PDO;

class ItemVendaService {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Criar item da venda
    public function create(int $venda_id, int $produto_id, int $quantidade, float $valor_unitario) {
        $sql = "INSERT INTO item_vendas (venda_id, produto_id, quantidade, valor_unitario) 
                VALUES (:venda_id, :produto_id, :quantidade, :valor_unitario)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':venda_id' => $venda_id,
            ':produto_id' => $produto_id,
            ':quantidade' => $quantidade,
            ':valor_unitario' => $valor_unitario
        ]);
    }

    // Listar itens de uma venda
    public function listPorVenda(int $venda_id) {
        $sql = "SELECT iv.*, p.nome AS produto_nome 
                FROM item_vendas iv
                JOIN produtos p ON p.id = iv.produto_id
                WHERE iv.venda_id = :venda_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':venda_id', $venda_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Deletar todos os itens de uma venda
    public function deletePorVenda(int $venda_id) {
        $sql = "DELETE FROM item_vendas WHERE venda_id = :venda_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':venda_id' => $venda_id]);
    }
}
?>

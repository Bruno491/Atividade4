<?php

namespace App\Services;

use App\Config\Database;
use PDO;

class VendaService {
    private PDO $db;

    public function __construct() {
        // instanciar a conexão
        $this->db = Database::getConnection();
    }

    // CRUD

    // CREATE - cria uma nova venda e retorna o ID
    public function create() {
        $sql = "INSERT INTO vendas (data_venda) VALUES (NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $this->db->lastInsertId();
    }

    // UPDATE - atualiza a data da venda
    public function update(int $id, string $data_venda) {
        $sql = "UPDATE vendas SET data_venda = :data_venda WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':data_venda' => $data_venda,
            ':id' => $id
        ]);
    }

    // DELETE - deleta a venda
    public function delete(int $id) {
        $sql = "DELETE FROM vendas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // LIST - lista todas as vendas ou uma venda específica
    public function list(?int $id = null) {
        $where = "";
        if ($id) {
            $where = " WHERE v.id = :id";
        }

        $sql = "SELECT v.* FROM vendas v $where ORDER BY v.id DESC";
        $stmt = $this->db->prepare($sql);

        if ($id) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
    
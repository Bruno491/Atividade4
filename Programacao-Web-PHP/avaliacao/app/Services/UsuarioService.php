<?php
namespace App\Services;

use App\Config\Database;
use PDO;

class UsuarioService {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    //Busca usuário por e-mail
    public function buscarPorEmail(string $email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Verifica login — retorna usuário autenticado ou false
    public function autenticar(string $email, string $senha) {
        $usuario = $this->buscarPorEmail($email);
        // Comparação direta, sem hash
        if ($usuario && $usuario['senha'] === $senha) {
            return $usuario;
        }
        return false;
    }
}
?>

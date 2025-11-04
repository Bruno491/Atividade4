<?php
namespace App\Config;

class Auth {
    public static function startSession(): void {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
    }

    public static function user(): ?array {
        self::startSession();
        return $_SESSION['usuario'] ?? null;
    }

    public static function check(): bool {
        return self::user() !== null;
    }

    public static function logout(): void {
        self::startSession();
        unset($_SESSION['usuario']);
        session_destroy();
    }
}
?>

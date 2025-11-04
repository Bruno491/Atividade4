<?php
namespace App\Views;

class Render {

    // Render padrão (com layout)
    public function render(string $view, array $data = []): void {
        extract($data);
        ob_start();
        require __DIR__ . '/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/layout.php'; // layout já imprime $content
    }


    // Render sem layout (ex: login)
    public function renderSimples(string $view, array $data = []): string {
        extract($data);
        ob_start();
        require __DIR__ . '/' . $view . '.php';
        return ob_get_clean();
    }
}
?>

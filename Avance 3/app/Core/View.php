<?php
final class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException('Vista no disponible.');
        }
        require __DIR__ . '/../Views/layouts/layout.php';
    }
}

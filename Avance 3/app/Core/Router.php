<?php
final class Router
{
    private array $routes = [];

    public function add(string $method, string $route, string $controller, string $action): void
    {
        $this->routes[$route][$method] = [$controller, $action];
    }

    public function dispatch(string $method, string $route): void
    {
        if (!isset($this->routes[$route][$method])) {
            http_response_code(isset($this->routes[$route]) ? 405 : 404);
            View::render('errors/error', [
                'title' => 'Ruta no disponible',
                'message' => 'La página solicitada no existe o el método no está permitido.',
                'heroTitle' => 'Error',
            ]);
            return;
        }
        [$controller, $action] = $this->routes[$route][$method];
        (new $controller())->$action();
    }
}

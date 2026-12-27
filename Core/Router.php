<?php

declare(strict_types=1);

namespace Core;

class Router
{
    private array $routes = [];

    /**
     * Registra uma rota GET (também atende requisições HEAD).
     */
    public function get(string $path, string $action): void
    {
        $this->addRoute('GET', $path, $action);
    }

    /**
     * Registra uma rota POST.
     */
    public function post(string $path, string $action): void
    {
        $this->addRoute('POST', $path, $action);
    }

    /**
     * Retorna as rotas registradas (útil para inspeção e testes).
     */
    public function getRoutes(): array
    {
        return $this->routes;
    }

    /**
     * Método auxiliar para adicionar a rota na lista.
     */
    private function addRoute(string $method, string $path, string $action): void
    {
        $normalizedPath = trim($path, '/');
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalizedPath,
            'action' => $action,
        ];
    }

    /**
     * Resolve uma rota sem executá-la (útil para testes unitários).
     */
    public function match(string $uri, string $method): ?array
    {
        $normalizedUri = trim($uri, '/');
        if ($normalizedUri === '' || $normalizedUri === 'index.php') {
            $normalizedUri = '';
        }

        $normalizedMethod = strtoupper($method);
        $effectiveMethod = $normalizedMethod === 'HEAD' ? 'GET' : $normalizedMethod;

        foreach ($this->routes as $route) {
            if ($route['method'] === $effectiveMethod && $route['path'] === $normalizedUri) {
                return $route;
            }
        }

        return null;
    }

    /**
     * Despacha a requisição para o controller e método corretos.
     */
    public function dispatch(string $uri, string $method): void
    {
        $route = $this->match($uri, $method);

        if ($route !== null) {
            $actionParts = explode('@', $route['action']);
            $controllerName = 'Controllers\\' . $actionParts[0];
            $methodName = $actionParts[1] ?? '';

            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if ($methodName !== '' && method_exists($controller, $methodName)) {
                    $controller->$methodName();
                    return;
                }
            }
        }

        http_response_code(404);
        $notFoundView = dirname(__DIR__) . '/Views/errors/404.php';
        if (is_file($notFoundView)) {
            require $notFoundView;
            return;
        }

        echo '404 - Página não encontrada.';
    }
}

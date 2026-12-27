<?php

declare(strict_types=1);

namespace Core;

/**
 * Roteador HTTP simples e previsível com suporte a GET, HEAD e POST.
 */
class Router
{
    /** @var array<int, array{method: string, path: string, action: string}> */
    private array $routes = [];

    public function get(string $path, string $action): void
    {
        $this->addRoute('GET', $path, $action);
    }

    public function post(string $path, string $action): void
    {
        $this->addRoute('POST', $path, $action);
    }

    private function addRoute(string $method, string $path, string $action): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => trim($path, '/'),
            'action' => $action,
        ];
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = trim($uri, '/');
        $method = strtoupper($method);
        $effectiveMethod = $method === 'HEAD' ? 'GET' : $method;

        foreach ($this->routes as $route) {
            if ($route['method'] !== $effectiveMethod || $route['path'] !== $uri) {
                continue;
            }

            [$controllerShort, $methodName] = explode('@', $route['action']);
            $controllerName = 'Controllers\\' . $controllerShort;

            if (!class_exists($controllerName) || !method_exists($controllerName, $methodName)) {
                http_response_code(500);
                $errorView = dirname(__DIR__) . '/Views/errors/500.php';
                if (is_file($errorView)) {
                    require $errorView;
                    return;
                }
                echo 'Erro interno: controller ou ação inexistente.';
                return;
            }

            $controller = new $controllerName();
            $controller->$methodName();
            return;
        }

        http_response_code(404);
        $viewFile = dirname(__DIR__) . '/Views/errors/404.php';
        if (is_file($viewFile)) {
            $requested = htmlspecialchars($uri === '' ? '/' : '/' . $uri, ENT_QUOTES, 'UTF-8');
            require $viewFile;
            return;
        }

        echo '404 - Página não encontrada.';
    }
}

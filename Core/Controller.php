<?php

declare(strict_types=1);

namespace Core;

abstract class Controller
{
    /**
     * Renderiza uma view passando variáveis de forma segura (EXTR_SKIP).
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = dirname(__DIR__) . "/Views/{$view}.php";

        if (is_file($viewFile)) {
            require $viewFile;
            return;
        }

        error_log("Core\\Controller: View '{$view}' não encontrada.");
        http_response_code(500);
        throw new \RuntimeException("View '{$view}' não encontrada.");
    }

    /**
     * Redireciona de forma portável usando Core\Url.
     */
    protected function redirect(string $path): never
    {
        header('Location: ' . Url::to($path));
        exit;
    }

    /**
     * Garante que o usuário esteja autenticado no painel administrativo.
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Valida token CSRF de requisições POST ou ações sensíveis.
     */
    protected function verifyCsrfOrRedirect(string $redirectPath, string $sessionErrorKey = 'error_msg', ?string $token = null): void
    {
        $submitted = $token ?? ($_POST['csrf_token'] ?? $_GET['csrf_token'] ?? null);
        if (!Security::verifyCsrf(is_string($submitted) ? $submitted : null)) {
            $_SESSION[$sessionErrorKey] = 'Sessão expirada ou token de segurança inválido. Tente novamente.';
            $this->redirect($redirectPath);
        }
    }
}

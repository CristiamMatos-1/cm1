<?php

declare(strict_types=1);

// Autoloader PSR-4 simples baseado na estrutura de pastas do projeto
spl_autoload_register(function (string $class): void {
    $baseDir = dirname(__DIR__) . '/';
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use Config\Env;
use Core\Router;
use Core\Security;
use Core\Url;

// Carrega variáveis de ambiente (.env)
Env::load();

$appDebug = Env::bool('APP_DEBUG', false);
$timezone = Env::get('APP_TIMEZONE', 'America/Sao_Paulo') ?? 'America/Sao_Paulo';
@date_default_timezone_set($timezone);

// Configuração segura de erros (exibe detalhes apenas se APP_DEBUG=true)
ini_set('display_errors', $appDebug ? '1' : '0');
ini_set('display_startup_errors', $appDebug ? '1' : '0');
error_reporting($appDebug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/php-error.log');

// Handler global de exceções para resiliência (ISO/IEC 25010 - Confiabilidade)
set_exception_handler(function (\Throwable $e) use ($appDebug): void {
    error_log(sprintf('[CM1 Exception] %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    if (!headers_sent()) {
        http_response_code(503);
        Security::sendSecurityHeaders();
    }
    $debugMessage = $appDebug ? ($e->getMessage() . "\n" . $e->getTraceAsString()) : null;
    $errorView = dirname(__DIR__) . '/Views/errors/500.php';
    if (is_file($errorView)) {
        require $errorView;
    } else {
        echo 'Serviço temporariamente indisponível.';
    }
    exit;
});

// Cabeçalhos HTTP seguros
Security::sendSecurityHeaders();

// Pasta de sessões isolada para compatibilidade com hospedagem compartilhada cPanel
$sessionPath = dirname(__DIR__) . '/sessions';
if (!is_dir($sessionPath)) {
    @mkdir($sessionPath, 0750, true);
}
if (is_writable($sessionPath)) {
    session_save_path($sessionPath);
}

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);

$cookiePath = Url::basePath();
$cookiePath = $cookiePath === '' ? '/' : $cookiePath . '/';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => $cookiePath,
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$router = new Router();

// ==========================================
// ROTAS PÚBLICAS E SAÚDE
// ==========================================
$router->get('/', 'HomeController@index');
$router->get('/materias', 'HomeController@materias');
$router->get('/artigo', 'HomeController@artigo');
$router->get('/pagina', 'HomeController@page');
$router->get('/health', 'HomeController@health');

// ==========================================
// ROTAS DE AUTENTICAÇÃO
// ==========================================
$router->get('/login', 'AuthController@login');
$router->post('/login/authenticate', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');

// ==========================================
// ROTAS DO PAINEL ADMINISTRATIVO (Protegidas)
// ==========================================
$router->get('/admin', 'AdminController@index');

// CRUD de Artigos
$router->get('/admin/articles', 'ArticleController@index');
$router->get('/admin/articles/create', 'ArticleController@create');
$router->post('/admin/articles/store', 'ArticleController@store');
$router->get('/admin/articles/edit', 'ArticleController@edit');
$router->post('/admin/articles/update', 'ArticleController@update');
$router->get('/admin/articles/delete', 'ArticleController@delete');

// Endpoint IA (Ajax)
$router->post('/admin/articles/generate-ai', 'ArticleController@generateAiContent');

// Configurações (WhatsApp, YouTube, Identidade, Redes Sociais)
$router->get('/admin/settings', 'SettingsController@index');
$router->post('/admin/settings/store', 'SettingsController@store');

// CRUD de Usuários
$router->get('/admin/users', 'AdminUserController@index');
$router->get('/admin/users/create', 'AdminUserController@create');
$router->post('/admin/users/store', 'AdminUserController@store');
$router->get('/admin/users/edit', 'AdminUserController@edit');
$router->post('/admin/users/update', 'AdminUserController@update');
$router->get('/admin/users/delete', 'AdminUserController@delete');

// CRUD de Páginas Institucionais
$router->get('/admin/pages', 'AdminPageController@index');
$router->get('/admin/pages/create', 'AdminPageController@create');
$router->post('/admin/pages/store', 'AdminPageController@store');
$router->get('/admin/pages/edit', 'AdminPageController@edit');
$router->post('/admin/pages/update', 'AdminPageController@update');
$router->get('/admin/pages/delete', 'AdminPageController@delete');

// Normaliza a URI da requisição de forma portável
$url = Url::normalizeRequestPath($_SERVER['REQUEST_URI'] ?? '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$router->dispatch($url, $method);

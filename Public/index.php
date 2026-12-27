<?php

declare(strict_types=1);

use Config\App;
use Core\Request;
use Core\Router;
use Core\Schema;
use Core\Security;

$root = dirname(__DIR__);

require $root . '/Config/App.php';
App::boot($root);

$debug = App::isDebug();
$timezone = App::env('APP_TIMEZONE', 'America/Sao_Paulo') ?? 'America/Sao_Paulo';
@date_default_timezone_set($timezone);

ini_set('display_errors', $debug ? '1' : '0');
ini_set('display_startup_errors', $debug ? '1' : '0');
error_reporting($debug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));
ini_set('log_errors', '1');

$logDir = $root . '/storage/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
ini_set('error_log', $logDir . '/php-error.log');

spl_autoload_register(function (string $class) use ($root): void {
    $file = $root . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require $root . '/Core/helpers.php';

// Handler global de exceções (ISO/IEC 25010 - Confiabilidade e Segurança)
set_exception_handler(function (\Throwable $e) use ($debug, $root): void {
    error_log(sprintf('[CM1 Exception] %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    if (!headers_sent()) {
        http_response_code(503);
        Security::sendSecurityHeaders();
    }
    $debugMessage = $debug ? ($e->getMessage() . "\n" . $e->getTraceAsString()) : null;
    $errorView = $root . '/Views/errors/500.php';
    if (is_file($errorView)) {
        require $errorView;
    } else {
        echo 'Serviço temporariamente indisponível.';
    }
    exit;
});

Security::sendSecurityHeaders();

$sessionPath = $root . '/sessions';
if (!is_dir($sessionPath)) {
    @mkdir($sessionPath, 0750, true);
}

$cookiePath = App::basePath() === '' ? '/' : App::basePath() . '/';
if (is_writable($sessionPath)) {
    session_save_path($sessionPath);
}

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => $cookiePath,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $isHttps,
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

Schema::ensure();

$router = new Router();

// ==========================================
// ROTAS PÚBLICAS, SEO E MONITORAMENTO
// ==========================================
$router->get('/', 'HomeController@index');
$router->get('/materias', 'HomeController@materias');
$router->get('/artigo', 'HomeController@artigo');
$router->get('/pagina', 'HomeController@page');
$router->get('/suporte', 'SupportController@index');
$router->get('/download', 'SupportController@download');
$router->get('/sitemap.xml', 'SeoController@sitemap');
$router->get('/robots.txt', 'SeoController@robots');
$router->get('/health', 'HomeController@health');

// ==========================================
// AUTENTICAÇÃO
// ==========================================
$router->get('/login', 'AuthController@login');
$router->post('/login/authenticate', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');

// ==========================================
// PAINEL ADMINISTRATIVO
// ==========================================
$router->get('/admin', 'AdminController@index');

$router->get('/admin/articles', 'ArticleController@index');
$router->get('/admin/articles/create', 'ArticleController@create');
$router->post('/admin/articles/store', 'ArticleController@store');
$router->get('/admin/articles/edit', 'ArticleController@edit');
$router->post('/admin/articles/update', 'ArticleController@update');
$router->post('/admin/articles/delete', 'ArticleController@delete');
$router->post('/admin/articles/generate-ai', 'ArticleController@generateAiContent');

$router->get('/admin/settings', 'SettingsController@index');
$router->post('/admin/settings/store', 'SettingsController@store');

$router->get('/admin/banners', 'AdminBannerController@index');
$router->get('/admin/banners/create', 'AdminBannerController@create');
$router->post('/admin/banners/store', 'AdminBannerController@store');
$router->get('/admin/banners/edit', 'AdminBannerController@edit');
$router->post('/admin/banners/update', 'AdminBannerController@update');
$router->post('/admin/banners/delete', 'AdminBannerController@delete');

$router->get('/admin/announcements', 'AdminAnnouncementController@index');
$router->get('/admin/announcements/create', 'AdminAnnouncementController@create');
$router->post('/admin/announcements/store', 'AdminAnnouncementController@store');
$router->get('/admin/announcements/edit', 'AdminAnnouncementController@edit');
$router->post('/admin/announcements/update', 'AdminAnnouncementController@update');
$router->post('/admin/announcements/delete', 'AdminAnnouncementController@delete');

$router->get('/admin/downloads', 'AdminDownloadController@index');
$router->post('/admin/downloads/page', 'AdminDownloadController@updatePage');
$router->get('/admin/downloads/create', 'AdminDownloadController@create');
$router->post('/admin/downloads/store', 'AdminDownloadController@store');
$router->get('/admin/downloads/edit', 'AdminDownloadController@edit');
$router->post('/admin/downloads/update', 'AdminDownloadController@update');
$router->post('/admin/downloads/status', 'AdminDownloadController@setStatus');

$router->get('/admin/users', 'AdminUserController@index');
$router->get('/admin/users/create', 'AdminUserController@create');
$router->post('/admin/users/store', 'AdminUserController@store');
$router->get('/admin/users/edit', 'AdminUserController@edit');
$router->post('/admin/users/update', 'AdminUserController@update');
$router->post('/admin/users/delete', 'AdminUserController@delete');
$router->post('/admin/users/anonymize', 'AdminUserController@anonymize');

$router->get('/admin/audit', 'AdminAuditController@index');

$router->get('/admin/pages', 'AdminPageController@index');
$router->get('/admin/pages/create', 'AdminPageController@create');
$router->post('/admin/pages/store', 'AdminPageController@store');
$router->get('/admin/pages/edit', 'AdminPageController@edit');
$router->post('/admin/pages/update', 'AdminPageController@update');
$router->post('/admin/pages/delete', 'AdminPageController@delete');

$router->dispatch(Request::path(), Request::method());

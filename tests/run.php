<?php

declare(strict_types=1);

/**
 * Suíte de testes automatizados de Segurança, Infraestrutura, Tema e Qualidade (ISO/IEC 25010 & 5055).
 * Executada via: bash scripts/test.sh (ou php tests/run.php)
 */

$root = dirname(__DIR__);

require_once $root . '/Config/App.php';
\Config\App::boot($root);

spl_autoload_register(function (string $class) use ($root): void {
    $file = $root . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

require_once $root . '/Core/helpers.php';

use Config\App;
use Config\Database;
use Core\Csrf;
use Core\HtmlContent;
use Core\Request;
use Core\Router;
use Core\Schema;
use Core\Security;
use Models\Article;
use Models\Page;
use Models\Setting;
use Models\User;

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  [PASS] {$label}\n";
    } else {
        $failed++;
        echo "  [FAIL] {$label}\n";
    }
}

function assertEquals(mixed $expected, mixed $actual, string $label): void
{
    assertTrue($expected === $actual, "{$label} (esperado=" . var_export($expected, true) . ", obtido=" . var_export($actual, true) . ")");
}

echo "\n[1] Testes de Segurança (Core\\Security & Core\\Csrf & Core\\HtmlContent)\n";
$_SESSION = [];
$token = Csrf::token();
assertTrue(strlen($token) === 64, 'Token CSRF possui 64 caracteres hexadecimais');
assertTrue(Csrf::validate($token), 'Csrf::validate aprova token válido');
assertTrue(!Csrf::validate('invalido'), 'Csrf::validate rejeita token inválido');
assertTrue(!Csrf::validate(null), 'Csrf::validate rejeita nulo');

assertEquals('Olá Mundo', Security::sanitizeText("  <b>Olá</b> Mundo\x00  "), 'Security::sanitizeText remove HTML e bytes nulos');
assertEquals('#', Security::sanitizeUrl('javascript:alert(1)'), 'Security::sanitizeUrl bloqueia javascript:');
assertEquals('#', Security::sanitizeUrl('data:text/html,xss'), 'Security::sanitizeUrl bloqueia data:');
assertEquals('#', Security::sanitizeUrl('//evil.example/x'), 'Security::sanitizeUrl bloqueia protocol-relative URL');
assertEquals('https://cristiammatos.teo.br', Security::sanitizeUrl('https://cristiammatos.teo.br'), 'Security::sanitizeUrl aceita HTTPS');
assertEquals('/materias', Security::sanitizeUrl('/materias'), 'Security::sanitizeUrl aceita caminho relativo');

$dirtyHtml = '<p onclick="evil()">Texto</p><script>alert(1)</script><a href="javascript:xss()" target="_blank">Link</a><img src="https://cristiammatos.teo.br/a.png" onerror="boom()">';
$cleanHtml = Security::sanitizeHtml($dirtyHtml);
assertTrue(!str_contains($cleanHtml, '<script>'), 'Security::sanitizeHtml remove tag script');
assertTrue(!str_contains($cleanHtml, 'alert(1)'), 'Security::sanitizeHtml remove corpo de script');
assertTrue(!str_contains($cleanHtml, 'onclick'), 'Security::sanitizeHtml remove atributo onclick');
assertTrue(!str_contains($cleanHtml, 'onerror'), 'Security::sanitizeHtml remove atributo onerror');
assertTrue(!str_contains($cleanHtml, 'javascript:'), 'Security::sanitizeHtml remove URI javascript:');
assertTrue(str_contains($cleanHtml, 'rel="noopener noreferrer"'), 'Security::sanitizeHtml adiciona rel=noopener noreferrer em target=_blank');
assertTrue(str_contains($cleanHtml, 'loading="lazy"'), 'Security::sanitizeHtml adiciona loading=lazy em imagens');

$cleanContent = HtmlContent::normalize('<p>A&ccedil;&atilde;o</p><script>evil()</script><a href="vbscript:x">link</a>');
assertTrue(str_contains($cleanContent, 'Ação'), 'HtmlContent::normalize converte entidades UTF-8');
assertTrue(!str_contains($cleanContent, 'evil()'), 'HtmlContent::normalize remove corpo de script');
assertTrue(!str_contains($cleanContent, 'vbscript:'), 'HtmlContent::normalize bloqueia vbscript:');

echo "\n[2] Testes de Roteamento (Core\\Router & Core\\Request)\n";
$router = new Router();
$called = false;
$router->get('/health', 'HomeController@health');
assertEquals('', Request::path(['REQUEST_URI' => '/cm1', 'SCRIPT_NAME' => '/cm1/Public/index.php']), 'Request::path normaliza /cm1 para home');
assertEquals('health', Request::path(['REQUEST_URI' => '/cm1/health', 'SCRIPT_NAME' => '/cm1/Public/index.php']), 'Request::path normaliza /cm1/health');
assertEquals('suporte', Request::path(['REQUEST_URI' => '/suporte', 'SCRIPT_NAME' => '/cm1/Public/index.php']), 'Request::path normaliza /suporte na raiz');

echo "\n[3] Testes de Integração de Modelos e Cache (SQLite in-memory)\n";
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');
Database::setConnectionForTesting($pdo, 'sqlite');
Setting::clearCache();
Schema::ensure(true);

$settingModel = new Setting();
assertTrue($settingModel->set('company_name', 'Cristiam Matos'), 'Setting::set persiste configuração');
assertEquals('Cristiam Matos', $settingModel->get('company_name'), 'Setting::get lê valor do cache atualizado');
Setting::clearCache();
assertEquals('Cristiam Matos', $settingModel->get('company_name'), 'Setting::get recarrega valor do banco após clearCache');

$userModel = new User();
$createdUser = $userModel->create(['name' => 'Editor QA', 'email' => 'qa@cristiammatos.teo.br', 'password' => 'S3nhaForte!2026']);
assertTrue($createdUser, 'User::create cria usuário com hash seguro');
$authUser = $userModel->authenticate('qa@cristiammatos.teo.br', 'S3nhaForte!2026');
assertTrue(is_array($authUser) && $authUser['email'] === 'qa@cristiammatos.teo.br', 'User::authenticate valida senha correta');
assertTrue($userModel->authenticate('qa@cristiammatos.teo.br', 'errada') === null, 'User::authenticate rejeita senha incorreta');

$articleModel = new Article();
$artCreated = $articleModel->create([
    'title' => 'Artigo ISO Qualidade',
    'slug' => 'artigo-iso-qualidade',
    'content' => '<p>Conteúdo de teste</p>',
    'featured_image' => null,
    'is_published' => 1,
    'author_id' => $authUser['id'],
]);
assertTrue((bool) $artCreated, 'Article::create persiste artigo publicado');
assertTrue(is_array($articleModel->findBySlug('artigo-iso-qualidade')), 'Article::findBySlug recupera artigo publicado');

$pageModel = new Page();
$pageCreated = $pageModel->create([
    'title' => 'Sobre QA',
    'slug' => 'sobre-qa',
    'content' => '<p>Institucional</p>',
    'is_published' => 1,
    'show_in_header' => 1,
    'show_in_footer' => 1,
    'show_in_news' => 0,
    'menu_order' => 1,
]);
assertTrue((bool) $pageCreated, 'Page::create persiste página institucional');
assertTrue(is_array($pageModel->findBySlug('sobre-qa')), 'Page::findBySlug recupera página publicada');

echo "\n[4] Testes de Modo Claro / Escuro (Tokens, JS e Views)\n";
$themeCss = (string) file_get_contents($root . '/Public/assets/css/theme.css');
$themeJs = (string) file_get_contents($root . '/Public/assets/js/theme.js');
$publicHeader = (string) file_get_contents($root . '/Views/layout/header.php');
$publicFooter = (string) file_get_contents($root . '/Views/layout/footer.php');
$adminHeader = (string) file_get_contents($root . '/Views/admin/partials/header.php');
$loginView = (string) file_get_contents($root . '/Views/auth/login.php');

assertTrue(str_contains($themeCss, '[data-theme="dark"]'), 'theme.css define tokens de tema escuro');
assertTrue(str_contains($themeCss, '[data-theme="light"]'), 'theme.css define tokens de tema claro');
assertTrue(str_contains($themeCss, 'prefers-reduced-motion'), 'theme.css respeita prefers-reduced-motion');
assertTrue(str_contains($themeJs, 'prefers-color-scheme: dark'), 'theme.js detecta preferência do SO');
assertTrue(str_contains($themeJs, 'localStorage'), 'theme.js persiste preferência em localStorage');
assertTrue(str_contains($publicHeader, 'data-theme-toggle'), 'Header público possui toggle de tema');
assertTrue(str_contains($adminHeader, 'data-theme-toggle'), 'Header administrativo possui toggle de tema');
assertTrue(str_contains($loginView, 'data-theme-toggle'), 'Tela de login possui toggle de tema');
assertTrue(str_contains($publicFooter, 'app-modal-panel'), 'Modais de LGPD e Avisos usam tokens semânticos de tema');
assertTrue(str_contains($publicHeader, "url('admin')") && str_contains($publicHeader, 'Área Administrativa'), 'Header público possui link de acesso à Área Administrativa');
assertTrue(str_contains($publicFooter, "url('admin')") && str_contains($publicFooter, 'Área Administrativa'), 'Rodapé público possui link de acesso à Área Administrativa');

$homeView = (string) file_get_contents($root . '/Views/home/index.php');
$uploadServiceCode = (string) file_get_contents($root . '/Core/Services/ImageUploadService.php');
assertTrue(str_contains($homeView, 'object-contain object-center'), 'Banners da home usam object-contain para não cortar textos das imagens');
assertTrue(str_contains($uploadServiceCode, 'resizeImageWithoutCrop'), 'Upload de banners preserva imagem inteira sem recorte');

Database::setConnectionForTesting(null);
Setting::clearCache();

echo "\nResultado tests/run.php: {$passed} aprovados, {$failed} falhas.\n";
exit($failed > 0 ? 1 : 0);

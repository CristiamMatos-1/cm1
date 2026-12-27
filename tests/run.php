<?php

declare(strict_types=1);

/**
 * Suíte de Testes Automatizados Unitários e de Integração - CM1
 * Execução: php tests/run.php (ou composer test)
 * Conformidade: ISO/IEC 12207, ISO/IEC 25010, ISO/IEC 25020
 */

spl_autoload_register(function (string $class): void {
    $baseDir = dirname(__DIR__) . '/';
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use Config\Database;
use Config\Env;
use Core\Router;
use Core\Security;
use Core\Url;
use Models\Article;
use Models\Page;
use Models\Setting;
use Models\User;

$passed = 0;
$failed = 0;
$failures = [];

function assertTrue(bool $condition, string $message): void
{
    global $passed, $failed, $failures;
    if ($condition) {
        $passed++;
        echo "  [OK] {$message}\n";
    } else {
        $failed++;
        $failures[] = $message;
        echo "  [FAIL] {$message}\n";
    }
}

function assertEquals(mixed $expected, mixed $actual, string $message): void
{
    $ok = ($expected === $actual);
    if (!$ok) {
        $message .= ' (esperado: ' . var_export($expected, true) . ', obtido: ' . var_export($actual, true) . ')';
    }
    assertTrue($ok, $message);
}

echo "=== CM1 Automated Test Suite ===\n\n";

// -----------------------------------------------------------------------------
// 1. Testes de Config\Env
// -----------------------------------------------------------------------------
echo "[1/5] Config\\Env\n";
$tmpEnv = sys_get_temp_dir() . '/cm1_test_' . bin2hex(random_bytes(4)) . '.env';
file_put_contents($tmpEnv, "# Comentario\nCM1_TEST_STR=\"DevSolutio\"\nCM1_TEST_BOOL=true\nCM1_TEST_SINGLE='abc'\n");
Env::reset();
Env::load($tmpEnv);
assertEquals('DevSolutio', Env::get('CM1_TEST_STR'), 'Carrega string com aspas duplas do .env');
assertEquals('abc', Env::get('CM1_TEST_SINGLE'), 'Carrega string com aspas simples do .env');
assertTrue(Env::bool('CM1_TEST_BOOL', false) === true, 'Converte booleano true corretamente');
assertEquals('fallback', Env::get('CM1_NON_EXISTENT_KEY', 'fallback'), 'Retorna fallback para chave inexistente');
@unlink($tmpEnv);

// -----------------------------------------------------------------------------
// 2. Testes de Core\Url
// -----------------------------------------------------------------------------
echo "\n[2/5] Core\\Url\n";
$_ENV['APP_BASE_PATH'] = '/cm1';
assertEquals('/cm1', Url::basePath(), 'Retorna basePath /cm1');
assertEquals('/cm1/', Url::to('/'), 'Constrói URL raiz com basePath');
assertEquals('/cm1/materias', Url::to('/materias'), 'Constrói URL de rota interna');
assertTrue(str_starts_with(Url::asset('/assets/css/theme.css'), '/cm1/Public/assets/css/theme.css?v='), 'Versiona URL de asset');
assertEquals('', Url::normalizeRequestPath('/cm1/'), 'Normaliza raiz /cm1/ para vazio');
assertEquals('materias', Url::normalizeRequestPath('/cm1/materias'), 'Normaliza /cm1/materias');
assertEquals('admin/articles', Url::normalizeRequestPath('/cm1/Public/index.php/admin/articles'), 'Normaliza caminho com Public/index.php');

// -----------------------------------------------------------------------------
// 3. Testes de Core\Security (CSRF, Anti-XSS, Sanitização)
// -----------------------------------------------------------------------------
echo "\n[3/5] Core\\Security\n";
$_SESSION = [];
$token = Security::csrfToken();
assertTrue(strlen($token) === 64, 'Gera token CSRF de 64 caracteres hexadecimais');
assertTrue(Security::verifyCsrf($token), 'Valida token CSRF legítimo');
assertTrue(!Security::verifyCsrf('token-invalido'), 'Rejeita token CSRF inválido');
assertEquals('Título limpo', Security::sanitizeText("  <b>Título</b> limpo\x00  "), 'Sanitiza texto plano removendo tags e caracteres de controle');
assertEquals('#', Security::sanitizeUrl('javascript:alert(1)', '#'), 'Bloqueia esquema javascript: em URLs');
assertEquals('https://devsolutio.com.br', Security::sanitizeUrl('https://devsolutio.com.br', '#'), 'Permite URLs HTTPS válidas');
assertEquals('/cm1/materias', Security::sanitizeUrl('/cm1/materias', '#'), 'Permite caminhos relativos seguros');

$dirtyHtml = '<h2>Título</h2><p onclick="alert(1)">Texto <a href="javascript:evil()" target="_blank">link</a> e <a href="https://example.com" target="_blank">ok</a></p><script>alert("xss")</script><img src="/cm1/Public/uploads/a.png" onerror="hack()">';
$cleanHtml = Security::sanitizeHtml($dirtyHtml);
assertTrue(!str_contains($cleanHtml, '<script'), 'Remove tags <script> do HTML');
assertTrue(!str_contains($cleanHtml, 'onclick'), 'Remove manipuladores onclick do HTML');
assertTrue(!str_contains($cleanHtml, 'onerror'), 'Remove manipuladores onerror do HTML');
assertTrue(!str_contains($cleanHtml, 'javascript:'), 'Remove URLs javascript: do HTML');
assertTrue(str_contains($cleanHtml, '<h2>Título</h2>'), 'Preserva tags seguras de formatação TinyMCE');
assertTrue(str_contains($cleanHtml, 'rel="noopener noreferrer"'), 'Adiciona rel=noopener noreferrer em links target=_blank');
assertTrue(str_contains($cleanHtml, 'loading="lazy"'), 'Adiciona loading=lazy em imagens de conteúdo');

// -----------------------------------------------------------------------------
// 4. Testes de Core\Router
// -----------------------------------------------------------------------------
echo "\n[4/5] Core\\Router\n";
$router = new Router();
$router->get('/', 'HomeController@index');
$router->get('/materias', 'HomeController@materias');
$router->post('/login/authenticate', 'AuthController@authenticate');

assertEquals('HomeController@index', $router->match('', 'GET')['action'] ?? null, 'Resolve GET /');
assertEquals('HomeController@index', $router->match('/', 'HEAD')['action'] ?? null, 'Resolve HEAD / para rota GET');
assertEquals('HomeController@materias', $router->match('/materias/', 'GET')['action'] ?? null, 'Resolve GET /materias/');
assertEquals('AuthController@authenticate', $router->match('/login/authenticate', 'POST')['action'] ?? null, 'Resolve POST /login/authenticate');
assertEquals(null, $router->match('/login/authenticate', 'GET'), 'Rejeita método HTTP incorreto em rota POST');
assertEquals(null, $router->match('/nao-existe', 'GET'), 'Retorna null para rota inexistente');

// -----------------------------------------------------------------------------
// 5. Testes de Integração de Models (SQLite em Memória)
// -----------------------------------------------------------------------------
echo "\n[5/5] Models (SQLite in-memory)\n";
if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    echo "  [SKIP] Driver pdo_sqlite indisponível neste ambiente.\n";
} else {
    $pdo = new PDO('sqlite::memory:');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT UNIQUE NOT NULL, password TEXT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE settings (key_name TEXT PRIMARY KEY, key_value TEXT NOT NULL)');
    $pdo->exec('CREATE TABLE pages (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, slug TEXT UNIQUE NOT NULL, content TEXT NOT NULL, is_published INTEGER DEFAULT 1, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE articles (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, slug TEXT UNIQUE NOT NULL, content TEXT NOT NULL, featured_image TEXT NULL, is_published INTEGER DEFAULT 0, author_id INTEGER NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');

    Database::setConnectionForTesting($pdo);
    Setting::clearCache();

    // Setting
    $settingModel = new Setting();
    assertTrue($settingModel->set('company_name', 'DevSolutio'), 'Salva configuração company_name');
    assertEquals('DevSolutio', $settingModel->get('company_name'), 'Lê configuração salva via cache/DB');
    assertTrue($settingModel->set('company_name', 'DevSolutio Pro'), 'Atualiza configuração existente');
    assertEquals('DevSolutio Pro', $settingModel->get('company_name'), 'Retorna valor atualizado de configuração');

    // User
    $userModel = new User();
    assertTrue($userModel->create(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => 'secret123']), 'Cria usuário com hash bcrypt');
    assertTrue(!$userModel->create(['name' => 'Dup', 'email' => 'admin@test.local', 'password' => 'secret123']), 'Impede e-mail duplicado');
    $authUser = $userModel->authenticate('admin@test.local', 'secret123');
    assertTrue($authUser !== null && !isset($authUser['password']), 'Autentica usuário e omite hash de senha');
    assertTrue($userModel->authenticate('admin@test.local', 'wrong') === null, 'Rejeita senha incorreta');
    assertTrue(!$userModel->delete((int) $authUser['id']), 'Impede exclusão do único usuário do sistema');
    assertEquals(1, $userModel->countAll(), 'Conta usuários corretamente');

    // Page
    $pageModel = new Page();
    $pageId = $pageModel->create(['title' => 'Sobre Nós', 'content' => '<p>Empresa</p>', 'is_published' => 1]);
    assertTrue($pageId > 0, 'Cria página institucional');
    $foundPage = $pageModel->findBySlug('sobre-nos');
    assertTrue($foundPage !== null && $foundPage['title'] === 'Sobre Nós', 'Busca página publicada por slug');
    assertEquals(1, $pageModel->countAll(), 'Conta páginas corretamente');

    // Article
    $articleModel = new Article();
    $slug = $articleModel->generateSlug('Conformidade ISO 25010');
    $artId = $articleModel->create([
        'title' => 'Conformidade ISO 25010',
        'slug' => $slug,
        'content' => '<p>Conteúdo técnico</p>',
        'is_published' => 1,
        'author_id' => (int) $authUser['id'],
    ]);
    assertTrue($artId > 0, 'Cria artigo publicado');
    $foundArt = $articleModel->findBySlug($slug);
    assertTrue($foundArt !== null && $foundArt['author_name'] === 'Admin', 'Busca artigo publicado com nome do autor');
    assertEquals(1, $articleModel->countAll(), 'Conta artigos corretamente');

    Database::setConnectionForTesting(null);
}

echo "\n=== Resultado: {$passed} passaram, {$failed} falharam ===\n";
if ($failed > 0) {
    exit(1);
}
exit(0);

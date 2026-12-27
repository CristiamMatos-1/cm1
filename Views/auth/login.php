<?php
use Core\Security;
use Core\Url;

$companyName = 'DevSolutio';
try {
    $companyName = (new \Models\Setting())->get('company_name', 'DevSolutio');
} catch (\Throwable $e) {
    // Fallback silencioso
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title ?? 'Login Administrativo') ?></title>
    <?php require dirname(__DIR__) . '/layout/theme_head.php'; ?>
</head>
<body class="app-body min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="fixed top-4 right-4 z-50">
        <button type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Alternar para modo escuro"
                title="Alternar tema claro/escuro"
                class="app-theme-toggle shadow-sm">
            <i data-theme-icon="sun" class="fa-solid fa-sun text-amber-400 hidden" aria-hidden="true"></i>
            <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
            <span data-theme-label class="text-xs font-semibold">Escuro</span>
        </button>
    </div>

    <main class="app-card p-8 rounded-xl w-full max-w-md shadow-lg">
        <div class="text-center mb-8">
            <div class="w-16 h-16 app-btn-primary rounded-full flex items-center justify-center font-bold text-3xl mx-auto mb-4 shadow">
                <?= Security::e(mb_substr($companyName, 0, 1, 'UTF-8')) ?>
            </div>
            <h1 class="text-2xl font-bold app-text-primary">Acesso Restrito</h1>
            <p class="app-text-muted text-sm mt-1">Insira suas credenciais para acessar o painel</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="app-alert-danger px-4 py-3 rounded mb-5 text-sm" role="alert">
                <span><?= Security::e($error) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= Security::e(Url::to('/login/authenticate')) ?>" method="POST" novalidate>
            <?= Security::csrfField() ?>

            <div class="mb-4">
                <label for="email" class="block app-label text-sm font-semibold mb-2">E-mail</label>
                <input type="email"
                       id="email"
                       name="email"
                       required
                       autofocus
                       autocomplete="username"
                       class="app-input w-full py-2.5 px-3 text-sm"
                       placeholder="admin@devsolutio.com.br">
            </div>

            <div class="mb-6">
                <label for="password" class="block app-label text-sm font-semibold mb-2">Senha</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="app-input w-full py-2.5 px-3 text-sm"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="app-btn-primary font-semibold py-2.5 px-4 rounded-md w-full shadow-sm">
                <i class="fa-solid fa-right-to-bracket mr-2" aria-hidden="true"></i> Entrar
            </button>

            <div class="mt-5 text-center">
                <a href="<?= Security::e(Url::to('/')) ?>" class="text-sm app-link hover:underline">
                    <i class="fa-solid fa-arrow-left mr-1" aria-hidden="true"></i> Voltar para o site
                </a>
            </div>
        </form>
    </main>

</body>
</html>

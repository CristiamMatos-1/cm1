<?php
use Models\Setting;

$loginCompanyName = 'Acesso Restrito';
$loginCompanyLogo = '';
try {
    $loginSettings = new Setting();
    $name = trim($loginSettings->get('company_name', ''));
    if ($name !== '') {
        $loginCompanyName = $name;
    }
    $loginCompanyLogo = $loginSettings->get('company_logo', '');
} catch (Throwable $e) {
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Login Administrativo') ?></title>
    <?php require dirname(__DIR__) . '/layout/theme_head.php'; ?>
</head>
<body class="app-body min-h-screen flex items-center justify-center p-4 antialiased relative">

    <div class="fixed top-4 right-4 z-20">
        <button type="button" data-theme-toggle class="app-theme-toggle" aria-pressed="false" aria-label="Alternar para modo escuro" title="Alternar para modo escuro">
            <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
            <i data-theme-icon="sun" class="fa-solid fa-sun hidden text-amber-400" aria-hidden="true"></i>
            <span data-theme-label>Escuro</span>
        </button>
    </div>

    <main class="app-card p-8 rounded-xl shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <?php if ($loginCompanyLogo !== ''): ?>
                <img src="<?= asset($loginCompanyLogo) ?>" alt="<?= e($loginCompanyName) ?>" class="h-12 w-auto object-contain mx-auto mb-4 app-logo-plate">
            <?php else: ?>
                <div class="w-16 h-16 app-btn-primary rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">
                    <?= e(mb_strtoupper(mb_substr($loginCompanyName, 0, 1))) ?>
                </div>
            <?php endif; ?>
            <h1 class="text-2xl font-bold app-text-primary">Acesso Restrito</h1>
            <p class="app-text-muted text-sm mt-1">Insira suas credenciais para acessar o painel</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="app-alert-danger px-4 py-3 rounded-md mb-5 text-sm" role="alert">
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= url('login/authenticate') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label for="email" class="block app-label text-sm font-semibold mb-1.5">E-mail</label>
                <input type="email" id="email" name="email" required autofocus autocomplete="email"
                       class="app-input w-full py-2.5 px-3 text-sm"
                       placeholder="seu@email.com">
            </div>

            <div>
                <label for="password" class="block app-label text-sm font-semibold mb-1.5">Senha</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                       class="app-input w-full py-2.5 px-3 text-sm"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="app-btn-primary font-bold py-2.5 px-4 rounded-md w-full mt-2">
                Entrar
            </button>

            <div class="pt-3 text-center">
                <a href="<?= url() ?>" class="text-sm app-link hover:underline">Voltar para o site</a>
            </div>
        </form>
    </main>

</body>
</html>

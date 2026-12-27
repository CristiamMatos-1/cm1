<?php
use Config\App;
use Core\Security;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviço temporariamente indisponível</title>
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

    <main class="app-card rounded-xl p-8 sm:p-10 max-w-lg w-full text-center shadow-lg">
        <div class="text-5xl font-extrabold text-amber-500 mb-3">503</div>
        <h1 class="text-2xl font-bold app-text-primary mb-3">Serviço temporariamente indisponível</h1>
        <p class="app-text-secondary mb-6">
            Ocorreu uma instabilidade interna ao processar sua solicitação. Nossa equipe já foi notificada nos logs do sistema.
        </p>
        <?php if (!empty($debugMessage)): ?>
            <pre class="text-left text-xs p-3 rounded app-surface-muted app-text-secondary overflow-x-auto mb-6"><?= Security::e($debugMessage) ?></pre>
        <?php endif; ?>
        <a href="<?= Security::e(App::url()) ?>" class="app-btn-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-semibold">
            <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Tentar novamente
        </a>
    </main>
</body>
</html>

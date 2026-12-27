<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada</title>
    <?php require dirname(__DIR__) . '/layout/theme_head.php'; ?>
</head>
<body class="app-body min-h-screen flex items-center justify-center p-6 antialiased relative">
    <div class="fixed top-4 right-4 z-20">
        <button type="button" data-theme-toggle class="app-theme-toggle" aria-pressed="false" aria-label="Alternar para modo escuro" title="Alternar para modo escuro">
            <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
            <i data-theme-icon="sun" class="fa-solid fa-sun hidden text-amber-400" aria-hidden="true"></i>
            <span data-theme-label>Escuro</span>
        </button>
    </div>

    <main class="max-w-lg w-full text-center app-card shadow-lg rounded-xl p-8 sm:p-10">
        <p class="text-sm font-semibold app-link uppercase tracking-wide">Erro 404</p>
        <h1 class="mt-2 text-3xl font-bold app-text-primary">Página não encontrada</h1>
        <p class="mt-3 app-text-secondary">A URL solicitada não corresponde a nenhuma rota do site.</p>
        <?php if (!empty($requested)): ?>
            <p class="mt-2 text-xs app-text-muted">URI: <?= $requested ?></p>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(\Config\App::url(), ENT_QUOTES, 'UTF-8') ?>" class="app-btn-primary inline-flex items-center gap-2 mt-6 px-5 py-2.5 rounded-md font-medium">
            <i class="fa-solid fa-house" aria-hidden="true"></i> Ir para a página inicial
        </a>
    </main>
</body>
</html>

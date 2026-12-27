<?php
use Core\Security;
use Core\Url;

$adminActive = $adminActive ?? 'dashboard';
$adminHeading = $adminHeading ?? ($title ?? 'Painel Administrativo');
$adminBackUrl = $adminBackUrl ?? null;
$useTinyMce = $useTinyMce ?? false;
$loggedUserName = $_SESSION['user_name'] ?? 'Administrador';

$adminBrandName = 'DevSolutio';
try {
    $adminBrandName = (new \Models\Setting())->get('company_name', 'DevSolutio');
} catch (\Throwable $e) {
    // Mantém fallback
}

$navItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-chart-line', 'url' => Url::to('/admin')],
    ['key' => 'articles', 'label' => 'Artigos / Matérias', 'icon' => 'fa-newspaper', 'url' => Url::to('/admin/articles')],
    ['key' => 'pages', 'label' => 'Páginas Institucionais', 'icon' => 'fa-file-alt', 'url' => Url::to('/admin/pages')],
    ['key' => 'users', 'label' => 'Usuários', 'icon' => 'fa-users', 'url' => Url::to('/admin/users')],
    ['key' => 'settings', 'label' => 'Configurações', 'icon' => 'fa-cog', 'url' => Url::to('/admin/settings')],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title ?? 'Painel Administrativo') ?></title>
    <?php require dirname(__DIR__, 2) . '/layout/theme_head.php'; ?>
    <?php if ($useTinyMce): ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof tinymce === 'undefined') {
                    return;
                }
                var isDark = document.documentElement.classList.contains('dark');
                tinymce.init({
                    selector: '#content-editor',
                    plugins: 'advlist autolink lists link image charmap preview anchor pagebreak',
                    toolbar_mode: 'floating',
                    height: 460,
                    content_style: isDark
                        ? 'body { background-color: #0f172a; color: #f1f5f9; font-family: system-ui, -apple-system, sans-serif; }'
                        : 'body { background-color: #ffffff; color: #0f172a; font-family: system-ui, -apple-system, sans-serif; }',
                    setup: function (editor) {
                        editor.on('init', function () {
                            if (window.CM1Theme) {
                                window.CM1Theme.syncUI();
                            }
                        });
                    }
                });
            });
        </script>
    <?php endif; ?>
</head>
<body class="app-body flex h-screen overflow-hidden antialiased">

    <!-- Sidebar -->
    <aside id="sidebar" class="app-sidebar w-64 flex-shrink-0 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out z-30 flex flex-col">
        <div class="h-16 flex items-center px-6 app-sidebar-header font-bold text-lg tracking-wider justify-between">
            <span class="truncate"><?= Security::e($adminBrandName) ?></span>
            <button type="button" id="close-sidebar" aria-label="Fechar menu lateral" class="md:hidden text-slate-300 hover:text-white p-1">
                <i class="fa-solid fa-times text-xl" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto" aria-label="Navegação administrativa">
            <?php foreach ($navItems as $item): ?>
                <?php $isActive = ($adminActive === $item['key']); ?>
                <a href="<?= Security::e($item['url']) ?>"
                   <?= $isActive ? 'aria-current="page"' : '' ?>
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium <?= $isActive ? 'app-sidebar-link-active' : 'app-sidebar-link' ?>">
                    <i class="fa-solid <?= Security::e($item['icon']) ?> w-4 text-center" aria-hidden="true"></i>
                    <span><?= Security::e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="p-4 app-sidebar-header text-xs text-slate-300 border-t border-slate-800">
            Logado como:<br>
            <span class="font-bold text-blue-400 text-sm"><?= Security::e($loggedUserName) ?></span>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top Header -->
        <header class="h-16 app-header flex items-center justify-between px-4 sm:px-6 z-20 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="open-sidebar" aria-label="Abrir menu lateral" class="md:hidden app-nav-link p-2 rounded-md">
                    <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                </button>
                <?php if (!empty($adminBackUrl)): ?>
                    <a href="<?= Security::e($adminBackUrl) ?>" class="app-text-muted hover:underline text-sm flex items-center gap-1 whitespace-nowrap">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar
                    </a>
                <?php endif; ?>
                <h1 class="text-lg sm:text-xl font-semibold app-text-primary truncate"><?= Security::e($adminHeading) ?></h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <button type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Alternar para modo escuro"
                        title="Alternar tema claro/escuro"
                        class="app-theme-toggle">
                    <i data-theme-icon="sun" class="fa-solid fa-sun text-amber-400 hidden" aria-hidden="true"></i>
                    <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                    <span data-theme-label class="hidden sm:inline text-xs font-semibold">Escuro</span>
                </button>

                <a href="<?= Security::e(Url::to('/')) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="hidden sm:inline-flex items-center gap-1.5 text-sm app-nav-link px-3 py-1.5 rounded-md">
                    <i class="fa-solid fa-external-link-alt" aria-hidden="true"></i>
                    <span>Ver Site</span>
                </a>

                <a href="<?= Security::e(Url::to('/logout')) ?>"
                   class="app-badge-danger px-3 sm:px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-1.5 hover:opacity-90">
                    <i class="fa-solid fa-sign-out-alt" aria-hidden="true"></i>
                    <span>Sair</span>
                </a>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 app-surface-page">

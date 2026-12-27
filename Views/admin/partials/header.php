<?php
use Models\Setting;

$currentNav = $currentNav ?? '';
$pageHeading = $pageHeading ?? ($title ?? 'Admin');
$user_name = $user_name ?? ($_SESSION['user_name'] ?? '');
$useTinymce = $useTinymce ?? false;
$adminCompanyName = 'Admin';
$adminCompanyLogo = '';
try {
    $adminSettings = new Setting();
    $adminCompanyName = $adminSettings->get('company_name', 'Admin');
    $adminCompanyLogo = $adminSettings->get('company_logo', '');
    if ($adminCompanyName === '') {
        $adminCompanyName = 'Admin';
    }
} catch (Throwable $e) {
    $adminCompanyName = 'Admin';
}
$navClass = static function (string $key, string $current): string {
    return $key === $current
        ? 'flex items-center gap-3 app-sidebar-link-active px-4 py-3 rounded-lg font-medium'
        : 'flex items-center gap-3 app-sidebar-link px-4 py-3 rounded-lg';
};
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? ($adminCompanyName . ' - Admin')) ?></title>
    <?php require dirname(__DIR__, 2) . '/layout/theme_head.php'; ?>
    <?php if ($useTinymce): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#content-editor',
        plugins: 'advlist autolink lists link image charmap preview anchor pagebreak',
        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | link image | removeformat',
        toolbar_mode: 'floating',
        height: 500,
        menubar: false,
        branding: false,
        // UTF-8 nativo: evita &ccedil; / &atilde; no HTML salvo
        entity_encoding: 'raw',
        encoding: 'html',
        convert_urls: false,
        verify_html: true,
        // Alinhamento justificado por padrão (artigos e páginas)
        content_style: 'body { font-family: system-ui, sans-serif; font-size: 16px; text-align: justify; }',
        setup: function (editor) {
          editor.on('init', function () {
            if (window.CM1Theme && typeof window.CM1Theme.syncUI === 'function') {
              window.CM1Theme.syncUI();
            }
          });
        }
      });
    </script>
    <?php endif; ?>
</head>
<body class="app-body flex h-screen overflow-hidden antialiased">

    <aside id="sidebar" class="app-sidebar w-64 flex-shrink-0 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out z-20 flex flex-col">
        <div class="h-16 flex items-center px-4 app-sidebar-header justify-between gap-2">
            <a href="<?= url('admin') ?>" class="flex items-center gap-2 min-w-0 font-bold text-lg tracking-wide text-white">
                <?php if (!empty($adminCompanyLogo)): ?>
                    <img src="<?= asset($adminCompanyLogo) ?>" alt="<?= e($adminCompanyName) ?>" class="h-8 w-auto max-w-[140px] object-contain bg-white/95 rounded px-1.5 py-0.5">
                <?php else: ?>
                    <span class="truncate"><?= e($adminCompanyName) ?></span>
                <?php endif; ?>
            </a>
            <button type="button" id="close-sidebar" class="md:hidden text-gray-300 hover:text-white flex-shrink-0" aria-label="Fechar menu">
                <i class="fa-solid fa-times text-xl" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto" aria-label="Menu administrativo">
            <a href="<?= url('admin') ?>" class="<?= $navClass('dashboard', $currentNav) ?>">
                <i class="fa-solid fa-chart-line w-5 text-center" aria-hidden="true"></i> Dashboard
            </a>
            <a href="<?= url('admin/articles') ?>" class="<?= $navClass('articles', $currentNav) ?>">
                <i class="fa-solid fa-newspaper w-5 text-center" aria-hidden="true"></i> Artigos / Matérias
            </a>
            <a href="<?= url('admin/pages') ?>" class="<?= $navClass('pages', $currentNav) ?>">
                <i class="fa-solid fa-file-alt w-5 text-center" aria-hidden="true"></i> Páginas Institucionais
            </a>
            <a href="<?= url('admin/downloads') ?>" class="<?= $navClass('downloads', $currentNav) ?>">
                <i class="fa-solid fa-headset w-5 text-center" aria-hidden="true"></i> Suporte e Downloads
            </a>
            <a href="<?= url('admin/banners') ?>" class="<?= $navClass('banners', $currentNav) ?>">
                <i class="fa-solid fa-images w-5 text-center" aria-hidden="true"></i> Banners
            </a>
            <a href="<?= url('admin/announcements') ?>" class="<?= $navClass('announcements', $currentNav) ?>">
                <i class="fa-solid fa-bullhorn w-5 text-center" aria-hidden="true"></i> Avisos
            </a>
            <a href="<?= url('admin/users') ?>" class="<?= $navClass('users', $currentNav) ?>">
                <i class="fa-solid fa-users w-5 text-center" aria-hidden="true"></i> Usuários
            </a>
            <a href="<?= url('admin/audit') ?>" class="<?= $navClass('audit', $currentNav) ?>">
                <i class="fa-solid fa-clipboard-list w-5 text-center" aria-hidden="true"></i> Auditoria
            </a>
            <a href="<?= url('admin/settings') ?>" class="<?= $navClass('settings', $currentNav) ?>">
                <i class="fa-solid fa-cog w-5 text-center" aria-hidden="true"></i> Configurações
            </a>
        </nav>
        <div class="p-4 app-sidebar-header text-sm">
            Logado como:<br>
            <span class="font-bold text-blue-400"><?= e($user_name) ?></span>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-16 app-header flex items-center justify-between px-4 sm:px-6 z-10 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="open-sidebar" class="md:hidden app-nav-link p-1" aria-label="Abrir menu">
                    <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                </button>
                <?php if (!empty($backUrl)): ?>
                    <a href="<?= e($backUrl) ?>" class="app-nav-link text-sm font-medium inline-flex items-center gap-1"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar</a>
                <?php endif; ?>
                <h2 class="text-lg sm:text-xl font-semibold app-text-primary truncate"><?= e($pageHeading) ?></h2>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" data-theme-toggle class="app-theme-toggle" aria-pressed="false" aria-label="Alternar para modo escuro" title="Alternar para modo escuro">
                    <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                    <i data-theme-icon="sun" class="fa-solid fa-sun hidden text-amber-400" aria-hidden="true"></i>
                    <span data-theme-label class="hidden sm:inline">Escuro</span>
                </button>
                <a href="<?= url() ?>" target="_blank" rel="noopener noreferrer" class="text-sm app-nav-link hidden sm:inline-flex items-center gap-1">
                    <i class="fa-solid fa-external-link-alt" aria-hidden="true"></i> Ver Site
                </a>
                <a href="<?= url('logout') ?>" class="app-badge-danger px-3 sm:px-4 py-2 rounded-md text-sm font-medium transition inline-flex items-center gap-2 hover:opacity-90">
                    <i class="fa-solid fa-sign-out-alt" aria-hidden="true"></i> <span class="hidden sm:inline">Sair</span>
                </a>
            </div>
        </header>
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 app-surface-page">

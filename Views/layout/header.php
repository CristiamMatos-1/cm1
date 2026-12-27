<?php
use Core\Request;
use Core\Services\SocialLinksService;
use Core\SupportPageCopy;
use Models\Page;
use Models\Setting;

$globalCompanyName = 'Cristiam Matos';
$globalCompanyLogo = '';
$menuPages = $menuPages ?? [];
$footerPages = $footerPages ?? [];
$clientAreaText = '';
$clientAreaLink = '#';
$supportLinkLabel = $supportLinkLabel ?? SupportPageCopy::DEFAULT_LINK;
$socialLinks = $socialLinks ?? [];

try {
    $globalSetting = new Setting();
    $globalCompanyName = $globalSetting->get('company_name', 'Cristiam Matos');
    $globalCompanyLogo = $globalSetting->get('company_logo', '');
    $clientAreaText = $globalSetting->get('client_area_text', '');
    $clientAreaLink = $globalSetting->get('client_area_link', '#');
    $supportLinkLabel = SupportPageCopy::linkLabel($globalSetting->get(SupportPageCopy::KEY_LINK, ''));
    $pageModel = new Page();
    if ($menuPages === []) {
        $menuPages = $pageModel->getPublishedFor(Page::PLACE_HEADER);
    }
    if ($footerPages === []) {
        $footerPages = $pageModel->getPublishedFor(Page::PLACE_FOOTER);
    }
    if ($socialLinks === []) {
        $socialLinks = (new SocialLinksService($globalSetting))->links();
    }
} catch (Throwable $e) {
    error_log('Layout header: ' . $e->getMessage());
}

$seo = $seo ?? [];
$seoTitle = trim((string) ($seo['title'] ?? '')) !== '' ? (string) $seo['title'] : (string) ($title ?? $globalCompanyName);
$seoDescription = trim((string) ($seo['description'] ?? ''));
$seoKeywords = trim((string) ($seo['keywords'] ?? ''));
$canonicalUrl = trim((string) ($canonicalUrl ?? ''));
$currentRoutePath = Request::path();
$currentPageSlug = trim((string) ($_GET['slug'] ?? ''));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($seoTitle) ?></title>
    <?php if ($seoDescription !== ''): ?>
        <meta name="description" content="<?= e($seoDescription) ?>">
    <?php endif; ?>
    <?php if ($seoKeywords !== ''): ?>
        <meta name="keywords" content="<?= e($seoKeywords) ?>">
    <?php endif; ?>
    <?php if ($canonicalUrl !== ''): ?>
        <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:title" content="<?= e($seoTitle) ?>">
    <?php if ($seoDescription !== ''): ?>
        <meta property="og:description" content="<?= e($seoDescription) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <?php require __DIR__ . '/theme_head.php'; ?>
</head>
<body class="app-body font-sans flex flex-col min-h-screen antialiased">
    <a href="#conteudo-principal" class="app-skip-link">Pular para o conteúdo principal</a>

    <header class="app-header sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-4">
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= url() ?>" class="flex items-center gap-2 min-w-0">
                        <?php if (!empty($globalCompanyLogo)): ?>
                            <img src="<?= asset($globalCompanyLogo) ?>" alt="<?= e($globalCompanyName) ?>" class="h-10 w-auto object-contain app-logo-plate">
                        <?php else: ?>
                            <span class="font-bold text-2xl app-text-primary tracking-tight truncate"><?= e($globalCompanyName) ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <nav class="hidden md:flex space-x-5 items-center" aria-label="Navegação principal">
                    <a href="<?= url() ?>" class="app-nav-link font-medium" <?= $currentRoutePath === '' ? 'aria-current="page"' : '' ?>>Início</a>
                    <a href="<?= url('materias') ?>" class="app-nav-link font-medium" <?= $currentRoutePath === 'materias' ? 'aria-current="page"' : '' ?>>Matérias</a>
                    <a href="<?= url('suporte') ?>" class="app-nav-link font-medium" <?= $currentRoutePath === 'suporte' ? 'aria-current="page"' : '' ?>><?= e($supportLinkLabel) ?></a>
                    <?php foreach ($menuPages as $mp): ?>
                        <?php $isCurrentPage = ($currentRoutePath === 'pagina' && $currentPageSlug === ($mp['slug'] ?? '')); ?>
                        <a href="<?= url('pagina', ['slug' => $mp['slug']]) ?>" class="app-nav-link font-medium" <?= $isCurrentPage ? 'aria-current="page"' : '' ?>><?= e($mp['title']) ?></a>
                    <?php endforeach; ?>
                    <?php if (!empty($socialLinks)): ?>
                        <div class="flex items-center gap-3 pl-3 border-l app-border">
                            <?php foreach ($socialLinks as $social): ?>
                                <?php if (($social['key'] ?? '') === 'whatsapp') continue; ?>
                                <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" class="app-nav-link" aria-label="<?= e($social['label']) ?>">
                                    <i class="<?= e($social['icon']) ?> text-lg" aria-hidden="true"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <button type="button" data-theme-toggle class="app-theme-toggle" aria-pressed="false" aria-label="Alternar para modo escuro" title="Alternar para modo escuro">
                        <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                        <i data-theme-icon="sun" class="fa-solid fa-sun hidden text-amber-400" aria-hidden="true"></i>
                        <span data-theme-label class="hidden lg:inline">Escuro</span>
                    </button>
                    <a href="<?= url('admin') ?>" class="app-btn-secondary px-3.5 py-2 rounded-md text-sm font-medium inline-flex items-center gap-1.5" title="Acessar Área Administrativa" aria-label="Área Administrativa">
                        <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
                        <span class="hidden xl:inline">Área Administrativa</span>
                        <span class="xl:hidden">Admin</span>
                    </a>
                    <?php if (!empty(trim($clientAreaText ?? ''))): ?>
                        <a href="<?= e($clientAreaLink) ?>" target="_blank" rel="noopener noreferrer" class="app-btn-primary px-5 py-2.5 rounded-md font-medium shadow-sm flex items-center gap-2">
                            <i class="fa-solid fa-user" aria-hidden="true"></i> <?= e($clientAreaText) ?>
                        </a>
                    <?php endif; ?>
                </nav>

                <div class="md:hidden flex items-center gap-2">
                    <button type="button" data-theme-toggle class="app-theme-toggle" aria-pressed="false" aria-label="Alternar para modo escuro" title="Alternar para modo escuro">
                        <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                        <i data-theme-icon="sun" class="fa-solid fa-sun hidden text-amber-400" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="mobile-menu-btn" class="app-nav-link focus:outline-none p-2" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobile-menu">
                        <i class="fa-solid fa-bars text-2xl" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden app-mobile-menu">
            <div class="px-3 pt-2 pb-4 space-y-1 shadow-inner">
                <a href="<?= url() ?>" class="block px-3 py-2 rounded-md text-base font-medium app-mobile-nav-link" <?= $currentRoutePath === '' ? 'aria-current="page"' : '' ?>>Início</a>
                <a href="<?= url('materias') ?>" class="block px-3 py-2 rounded-md text-base font-medium app-mobile-nav-link" <?= $currentRoutePath === 'materias' ? 'aria-current="page"' : '' ?>>Matérias</a>
                <a href="<?= url('suporte') ?>" class="block px-3 py-2 rounded-md text-base font-medium app-mobile-nav-link" <?= $currentRoutePath === 'suporte' ? 'aria-current="page"' : '' ?>><?= e($supportLinkLabel) ?></a>
                <?php foreach ($menuPages as $mp): ?>
                    <?php $isCurrentPage = ($currentRoutePath === 'pagina' && $currentPageSlug === ($mp['slug'] ?? '')); ?>
                    <a href="<?= url('pagina', ['slug' => $mp['slug']]) ?>" class="block px-3 py-2 rounded-md text-base font-medium app-mobile-nav-link" <?= $isCurrentPage ? 'aria-current="page"' : '' ?>><?= e($mp['title']) ?></a>
                <?php endforeach; ?>
                <?php if (!empty($socialLinks)): ?>
                    <div class="flex flex-wrap gap-4 px-3 py-3 border-t app-border mt-2">
                        <?php foreach ($socialLinks as $social): ?>
                            <?php if (($social['key'] ?? '') === 'whatsapp') continue; ?>
                            <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" class="app-nav-link" aria-label="<?= e($social['label']) ?>">
                                <i class="<?= e($social['icon']) ?> text-xl" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a href="<?= url('admin') ?>" class="block mt-2 px-3 py-2.5 text-center rounded-md text-base font-medium app-btn-secondary">
                    <i class="fa-solid fa-lock mr-2" aria-hidden="true"></i> Área Administrativa
                </a>
                <?php if (!empty(trim($clientAreaText ?? ''))): ?>
                    <a href="<?= e($clientAreaLink) ?>" target="_blank" rel="noopener noreferrer" class="block mt-2 px-3 py-2.5 text-center rounded-md text-base font-medium app-btn-primary">
                        <i class="fa-solid fa-user mr-2" aria-hidden="true"></i> <?= e($clientAreaText) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main id="conteudo-principal" class="flex-grow">

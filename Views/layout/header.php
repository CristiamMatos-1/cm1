<?php
use Core\Security;
use Core\Url;

// Busca as configurações globais de logo, nome e SEO com fallback resiliente
$globalCompanyName = 'DevSolutio';
$globalCompanyLogo = '';
$menuPages = [];
$clientAreaText = 'Área do Cliente';
$clientAreaLink = 'https://devsolutio.com.br/cm/';
$defaultMetaDesc = 'Soluções em tecnologia da informação, desenvolvimento de sistemas e infraestrutura moderna.';

try {
    $globalSetting = new \Models\Setting();
    $globalCompanyName = $globalSetting->get('company_name', 'DevSolutio');
    $globalCompanyLogo = $globalSetting->get('company_logo', '');
    $clientAreaText = $globalSetting->get('client_area_text', 'Área do Cliente');
    $clientAreaLink = Security::sanitizeUrl($globalSetting->get('client_area_link', 'https://devsolutio.com.br/cm/'), '#');
    $defaultMetaDesc = $globalSetting->get('hero_subtitle', $defaultMetaDesc);

    $pageModel = new \Models\Page();
    $menuPages = $pageModel->getPublished();
} catch (\Throwable $e) {
    error_log('Views/layout/header: Falha ao carregar configurações globais: ' . $e->getMessage());
}

$pageTitleTag = $title ?? ($globalCompanyName . ' - Soluções em Tecnologia');
$pageMetaDescription = trim(strip_tags((string) ($metaDescription ?? $defaultMetaDesc)));
$canonicalUrl = $canonicalUrl ?? Url::currentUrl();
$currentSlug = $_GET['slug'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($pageTitleTag) ?></title>
    <?php if ($pageMetaDescription !== ''): ?>
        <meta name="description" content="<?= Security::e($pageMetaDescription) ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= Security::e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= Security::e($pageTitleTag) ?>">
    <?php if ($pageMetaDescription !== ''): ?>
        <meta property="og:description" content="<?= Security::e($pageMetaDescription) ?>">
    <?php endif; ?>
    <meta property="og:type" content="<?= Security::e($ogType ?? 'website') ?>">
    <meta property="og:locale" content="pt_BR">
    <?php require __DIR__ . '/theme_head.php'; ?>
</head>
<body class="app-body font-sans flex flex-col min-h-screen antialiased">
    <a href="#main-content" class="app-skip-link">Pular para o conteúdo principal</a>

    <!-- Navbar -->
    <header class="app-header sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-4">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= Security::e(Url::to('/')) ?>" class="flex items-center gap-2.5 group">
                        <?php if (!empty($globalCompanyLogo)): ?>
                            <img src="<?= Security::e(Url::upload($globalCompanyLogo)) ?>"
                                 alt="<?= Security::e($globalCompanyName) ?>"
                                 class="h-10 w-auto object-contain rounded bg-white p-0.5"
                                 decoding="async">
                        <?php else: ?>
                            <div class="w-10 h-10 app-btn-primary rounded-lg flex items-center justify-center font-bold text-xl shadow-sm">
                                <?= Security::e(mb_substr($globalCompanyName, 0, 1, 'UTF-8')) ?>
                            </div>
                        <?php endif; ?>
                        <span class="font-bold text-xl sm:text-2xl app-text-primary tracking-tight">
                            <?= Security::e($globalCompanyName) ?>
                        </span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center gap-6 lg:gap-7" aria-label="Navegação principal">
                    <a href="<?= Security::e(Url::to('/')) ?>"
                       <?= Url::isCurrent('/') ? 'aria-current="page"' : '' ?>
                       class="app-nav-link font-medium">Início</a>
                    <a href="<?= Security::e(Url::to('/materias')) ?>"
                       <?= Url::isCurrent('/materias') ? 'aria-current="page"' : '' ?>
                       class="app-nav-link font-medium">Matérias</a>
                    <?php foreach ($menuPages as $mp): ?>
                        <a href="<?= Security::e(Url::to('/pagina') . '?slug=' . urlencode($mp['slug'])) ?>"
                           <?= (Url::isCurrent('/pagina') && $currentSlug === $mp['slug']) ? 'aria-current="page"' : '' ?>
                           class="app-nav-link font-medium"><?= Security::e($mp['title']) ?></a>
                    <?php endforeach; ?>

                    <!-- Toggle de Tema Claro / Escuro -->
                    <button type="button"
                            data-theme-toggle
                            aria-pressed="false"
                            aria-label="Alternar para modo escuro"
                            title="Alternar tema claro/escuro"
                            class="app-theme-toggle">
                        <i data-theme-icon="sun" class="fa-solid fa-sun text-amber-400 hidden" aria-hidden="true"></i>
                        <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                        <span data-theme-label class="hidden lg:inline text-xs font-semibold">Escuro</span>
                    </button>

                    <!-- Área do Cliente (Link Externo) -->
                    <?php if (!empty(trim($clientAreaText ?? ''))): ?>
                        <a href="<?= Security::e($clientAreaLink) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="app-btn-primary px-5 py-2.5 rounded-md font-medium shadow-sm flex items-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                            <span><?= Security::e($clientAreaText) ?></span>
                        </a>
                    <?php endif; ?>
                </nav>

                <!-- Mobile Controls (Theme Toggle + Menu Button) -->
                <div class="md:hidden flex items-center gap-2">
                    <button type="button"
                            data-theme-toggle
                            aria-pressed="false"
                            aria-label="Alternar para modo escuro"
                            title="Alternar tema claro/escuro"
                            class="app-theme-toggle px-2.5">
                        <i data-theme-icon="sun" class="fa-solid fa-sun text-amber-400 hidden" aria-hidden="true"></i>
                        <i data-theme-icon="moon" class="fa-solid fa-moon" aria-hidden="true"></i>
                    </button>
                    <button type="button"
                            id="mobile-menu-btn"
                            aria-controls="mobile-menu"
                            aria-expanded="false"
                            aria-label="Abrir menu de navegação"
                            class="app-nav-link p-2 rounded-md">
                        <i class="fa-solid fa-bars text-2xl" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Escondido por padrão) -->
        <div id="mobile-menu" class="hidden md:hidden app-mobile-menu">
            <nav class="px-3 pt-2 pb-4 space-y-1 shadow-inner" aria-label="Navegação móvel">
                <a href="<?= Security::e(Url::to('/')) ?>"
                   <?= Url::isCurrent('/') ? 'aria-current="page"' : '' ?>
                   class="app-mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium">Início</a>
                <a href="<?= Security::e(Url::to('/materias')) ?>"
                   <?= Url::isCurrent('/materias') ? 'aria-current="page"' : '' ?>
                   class="app-mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium">Matérias</a>
                <?php foreach ($menuPages as $mp): ?>
                    <a href="<?= Security::e(Url::to('/pagina') . '?slug=' . urlencode($mp['slug'])) ?>"
                       <?= (Url::isCurrent('/pagina') && $currentSlug === $mp['slug']) ? 'aria-current="page"' : '' ?>
                       class="app-mobile-nav-link block px-3 py-2.5 rounded-md text-base font-medium"><?= Security::e($mp['title']) ?></a>
                <?php endforeach; ?>

                <?php if (!empty(trim($clientAreaText ?? ''))): ?>
                    <a href="<?= Security::e($clientAreaLink) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="app-btn-primary block mt-3 px-3 py-2.5 text-center rounded-md text-base font-medium shadow-sm">
                        <i class="fa-solid fa-user mr-2" aria-hidden="true"></i> <?= Security::e($clientAreaText) ?>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="flex-grow">

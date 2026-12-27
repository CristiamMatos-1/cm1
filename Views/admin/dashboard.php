<?php
use Core\Security;
use Core\Url;

$adminActive = 'dashboard';
$adminHeading = 'Visão Geral';
require __DIR__ . '/layout/header.php';
?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    <!-- Card Artigos -->
    <div class="app-card rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium app-text-muted mb-1">Total de Artigos</p>
                <h2 class="text-3xl font-bold app-text-primary"><?= (int) ($stats['articles'] ?? 0) ?></h2>
            </div>
            <div class="w-12 h-12 app-badge-soft rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-newspaper" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <!-- Card Páginas -->
    <div class="app-card rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium app-text-muted mb-1">Páginas Institucionais</p>
                <h2 class="text-3xl font-bold app-text-primary"><?= (int) ($stats['pages'] ?? 0) ?></h2>
            </div>
            <div class="w-12 h-12 app-badge-success rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-alt" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <!-- Card Usuários -->
    <div class="app-card rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium app-text-muted mb-1">Usuários Ativos</p>
                <h2 class="text-3xl font-bold app-text-primary"><?= (int) ($stats['users'] ?? 0) ?></h2>
            </div>
            <div class="w-12 h-12 app-badge-warning rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-users" aria-hidden="true"></i>
            </div>
        </div>
    </div>
</div>

<div class="app-card rounded-lg p-6 mb-6">
    <h2 class="text-lg font-semibold app-text-primary mb-2">Bem-vindo ao Painel Administrativo, <?= Security::e($user_name ?? 'Administrador') ?></h2>
    <p class="app-text-secondary text-sm leading-relaxed">
        O ambiente restrito está ativo. Utilize o menu lateral ou os atalhos abaixo para gerenciar matérias, páginas institucionais, usuários e integrações do site.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Atalhos de Páginas -->
    <div class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 border-b app-border pb-2">Atalhos de Conteúdo</h2>
        <ul class="space-y-3 text-sm">
            <li>
                <a href="<?= Security::e(Url::to('/admin/articles/create')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-solid fa-plus w-6 app-text-muted" aria-hidden="true"></i> Criar Novo Artigo
                </a>
            </li>
            <li>
                <a href="<?= Security::e(Url::to('/admin/pages')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-solid fa-list w-6 app-text-muted" aria-hidden="true"></i> Listar Todas as Páginas
                </a>
            </li>
            <li>
                <a href="<?= Security::e(Url::to('/admin/pages/create')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-solid fa-file-circle-plus w-6 app-text-muted" aria-hidden="true"></i> Criar Nova Página
                </a>
            </li>
        </ul>
    </div>

    <!-- Configurações do Site -->
    <div class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 border-b app-border pb-2">Configurações do Site</h2>
        <ul class="space-y-3 text-sm">
            <li>
                <a href="<?= Security::e(Url::to('/admin/settings')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-brands fa-whatsapp w-6 text-emerald-500" aria-hidden="true"></i> Alterar WhatsApp e Contatos
                </a>
            </li>
            <li>
                <a href="<?= Security::e(Url::to('/admin/settings')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-brands fa-youtube w-6 text-red-500" aria-hidden="true"></i> Configurar Vídeo do YouTube
                </a>
            </li>
            <li>
                <a href="<?= Security::e(Url::to('/admin/users')) ?>" class="flex items-center app-link hover:underline">
                    <i class="fa-solid fa-user-shield w-6 text-blue-500" aria-hidden="true"></i> Gerenciar Usuários Administradores
                </a>
            </li>
        </ul>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>

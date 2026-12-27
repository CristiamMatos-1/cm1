<?php
use Core\Security;
use Core\Url;

$title = 'Página não encontrada (404)';
require dirname(__DIR__) . '/layout/header.php';
?>

<section class="app-surface-page py-20">
    <div class="max-w-xl mx-auto px-4 text-center">
        <div class="app-card rounded-xl p-10">
            <div class="text-6xl font-extrabold app-link mb-3">404</div>
            <h1 class="text-2xl font-bold app-text-primary mb-3">Página não encontrada</h1>
            <p class="app-text-secondary mb-8">
                O endereço solicitado não existe ou foi movido. Utilize o botão abaixo para retornar à página inicial.
            </p>
            <a href="<?= Security::e(Url::to('/')) ?>" class="app-btn-primary inline-flex items-center gap-2 px-6 py-3 rounded-md font-semibold shadow-sm">
                <i class="fa-solid fa-house" aria-hidden="true"></i> Voltar para o Início
            </a>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

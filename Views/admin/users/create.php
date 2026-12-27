<?php
use Core\Security;
use Core\Url;

$adminActive = 'users';
$adminHeading = 'Novo Usuário';
$adminBackUrl = Url::to('/admin/users');
require dirname(__DIR__) . '/layout/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<div class="app-card rounded-lg overflow-hidden max-w-2xl">
    <form action="<?= Security::e(Url::to('/admin/users/store')) ?>" method="POST" class="p-6 space-y-6">
        <?= Security::csrfField() ?>

        <div>
            <label for="name" class="block text-sm font-medium app-label mb-2">Nome Completo <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required class="app-input block w-full sm:text-sm p-2.5">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium app-label mb-2">E-mail de Acesso <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" required class="app-input block w-full sm:text-sm p-2.5">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium app-label mb-2">Senha <span class="text-red-500">*</span></label>
            <input type="password" name="password" id="password" required minlength="6" autocomplete="new-password"
                   class="app-input block w-full sm:text-sm p-2.5">
            <p class="text-xs app-text-muted mt-1">Mínimo de 6 caracteres.</p>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t app-border">
            <a href="<?= Security::e(Url::to('/admin/users')) ?>" class="app-btn-secondary px-5 py-2.5 rounded-md text-sm font-medium">
                Cancelar
            </a>
            <button type="submit" class="app-btn-primary px-6 py-2.5 rounded-md text-sm font-semibold shadow-sm">
                Salvar Usuário
            </button>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
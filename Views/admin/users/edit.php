<?php
use Core\Security;
use Core\Url;

$adminActive = 'users';
$adminHeading = 'Editar Usuário';
$adminBackUrl = Url::to('/admin/users');
require dirname(__DIR__) . '/layout/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<div class="app-card rounded-lg overflow-hidden max-w-2xl">
    <form action="<?= Security::e(Url::to('/admin/users/update')) ?>" method="POST" class="p-6 space-y-6">
        <?= Security::csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

        <div>
            <label for="name" class="block text-sm font-medium app-label mb-2">Nome Completo <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required value="<?= Security::e($user['name']) ?>"
                   class="app-input block w-full sm:text-sm p-2.5">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium app-label mb-2">E-mail de Acesso <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" required value="<?= Security::e($user['email']) ?>"
                   class="app-input block w-full sm:text-sm p-2.5">
        </div>

        <div class="app-surface-muted p-4 rounded-md border app-border mt-6">
            <h2 class="text-sm font-semibold app-text-primary mb-2">
                <i class="fa-solid fa-lock app-text-muted mr-2" aria-hidden="true"></i>Alterar Senha
            </h2>
            <p class="text-xs app-text-muted mb-4">Se não quiser alterar a senha atual, deixe este campo em branco.</p>
            <div>
                <label for="password" class="block text-sm font-medium app-label mb-2">Nova Senha</label>
                <input type="password" name="password" id="password" minlength="6" autocomplete="new-password"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t app-border">
            <a href="<?= Security::e(Url::to('/admin/users')) ?>" class="app-btn-secondary px-5 py-2.5 rounded-md text-sm font-medium">
                Cancelar
            </a>
            <button type="submit" class="app-btn-primary px-6 py-2.5 rounded-md text-sm font-semibold shadow-sm">
                Salvar Alterações
            </button>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
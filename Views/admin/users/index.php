<?php
use Core\Security;
use Core\Url;

$adminActive = 'users';
$adminHeading = 'Gerenciar Usuários';
require dirname(__DIR__) . '/layout/header.php';
?>

<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h2 class="text-lg font-medium app-text-secondary">Lista de Usuários</h2>
    <a href="<?= Security::e(Url::to('/admin/users/create')) ?>" class="app-btn-primary px-4 py-2 rounded-md shadow-sm text-sm font-semibold inline-flex items-center gap-2">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
        <span>Novo Usuário</span>
    </a>
</div>

<?php if (!empty($msg)): ?>
    <div class="app-alert-success p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($msg) ?></p>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<!-- Desktop Table -->
<div class="hidden md:block app-card rounded-lg overflow-hidden">
    <table class="min-w-full divide-y app-border">
        <thead class="app-table-head">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Nome</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">E-mail</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Criado em</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Ações</th>
            </tr>
        </thead>
        <tbody class="app-table-body divide-y app-border">
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-sm app-text-muted text-center">Nenhum usuário encontrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr class="app-table-row">
                        <td class="px-6 py-4 whitespace-nowrap text-sm app-text-muted">#<?= (int) $user['id'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium app-text-primary"><?= Security::e($user['name']) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm app-text-muted"><?= Security::e($user['email']) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm app-text-muted"><?= Security::e(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="<?= Security::e(Url::to('/admin/users/edit') . '?id=' . (int) $user['id']) ?>"
                               class="inline-flex items-center app-badge-soft px-3 py-1 rounded mr-2 hover:opacity-85 transition">
                                <i class="fa-solid fa-edit mr-1" aria-hidden="true"></i> Editar
                            </a>
                            <a href="<?= Security::e(Url::to('/admin/users/delete') . '?id=' . (int) $user['id'] . '&csrf_token=' . urlencode(Security::csrfToken())) ?>"
                               data-confirm-message="Tem certeza que deseja excluir este usuário?"
                               class="inline-flex items-center app-badge-danger px-3 py-1 rounded hover:opacity-85 transition">
                                <i class="fa-solid fa-trash mr-1" aria-hidden="true"></i> Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Mobile Cards -->
<div class="md:hidden space-y-4">
    <?php if (empty($users)): ?>
        <div class="app-card rounded-lg p-6 text-center app-text-muted">
            Nenhum usuário encontrado.
        </div>
    <?php else: ?>
        <?php foreach ($users as $user): ?>
            <div class="app-card rounded-lg p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-bold app-text-primary"><?= Security::e($user['name']) ?></h3>
                    <span class="text-xs app-text-muted app-surface-muted px-2 py-1 rounded">#<?= (int) $user['id'] ?></span>
                </div>
                <p class="text-sm app-text-secondary mb-1"><i class="fa-solid fa-envelope mr-1" aria-hidden="true"></i> <?= Security::e($user['email']) ?></p>
                <p class="text-sm app-text-muted mb-4"><i class="fa-solid fa-calendar mr-1" aria-hidden="true"></i> Criado: <?= Security::e(date('d/m/Y', strtotime($user['created_at']))) ?></p>

                <div class="flex gap-2 border-t app-border pt-3">
                    <a href="<?= Security::e(Url::to('/admin/users/edit') . '?id=' . (int) $user['id']) ?>"
                       class="flex-1 app-badge-soft text-center py-2 rounded-md font-medium text-sm transition hover:opacity-85">
                        <i class="fa-solid fa-edit mr-1" aria-hidden="true"></i> Editar
                    </a>
                    <a href="<?= Security::e(Url::to('/admin/users/delete') . '?id=' . (int) $user['id'] . '&csrf_token=' . urlencode(Security::csrfToken())) ?>"
                       data-confirm-message="Tem certeza que deseja excluir este usuário?"
                       class="flex-1 app-badge-danger text-center py-2 rounded-md font-medium text-sm transition hover:opacity-85">
                        <i class="fa-solid fa-trash mr-1" aria-hidden="true"></i> Excluir
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
<?php
use Core\Security;
use Core\Url;

$adminActive = 'pages';
$adminHeading = 'Gerenciar Páginas Fixas';
require dirname(__DIR__) . '/layout/header.php';
?>

<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h2 class="text-lg font-medium app-text-secondary">Lista de Páginas</h2>
    <a href="<?= Security::e(Url::to('/admin/pages/create')) ?>" class="app-btn-primary px-4 py-2 rounded-md shadow-sm text-sm font-semibold inline-flex items-center gap-1.5">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Nova Página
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

<div class="app-card rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y app-border">
            <thead class="app-table-head">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Título</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="app-table-body divide-y app-border">
                <?php if (empty($pages)): ?>
                    <tr><td colspan="3" class="px-6 py-8 text-center app-text-muted">Nenhuma página encontrada.</td></tr>
                <?php else: ?>
                    <?php foreach ($pages as $page): ?>
                        <tr class="app-table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium app-text-primary">
                                    <i class="fa-solid fa-file-alt app-text-muted mr-2" aria-hidden="true"></i>
                                    <?= Security::e($page['title']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($page['is_published'])): ?>
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full app-badge-success">Publicado</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full app-badge-warning">Oculto</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="<?= Security::e(Url::to('/admin/pages/edit') . '?id=' . (int) $page['id']) ?>"
                                   class="inline-flex items-center app-badge-soft px-3 py-1 rounded mr-2 hover:opacity-85 transition">
                                    <i class="fa-solid fa-edit mr-1" aria-hidden="true"></i> Editar
                                </a>
                                <a href="<?= Security::e(Url::to('/admin/pages/delete') . '?id=' . (int) $page['id'] . '&csrf_token=' . urlencode(Security::csrfToken())) ?>"
                                   data-confirm-message="Tem certeza que deseja excluir esta página institucional?"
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
</div>

<div class="mt-6 text-sm app-text-muted">
    <p><i class="fa-solid fa-info-circle mr-1" aria-hidden="true"></i> Você pode criar novas páginas institucionais ou editar as existentes. Use o status "Oculto" para remover temporariamente do ar.</p>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
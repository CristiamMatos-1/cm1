<?php
use Core\Security;
use Core\Url;

$adminActive = 'articles';
$adminHeading = 'Gerenciar Artigos';
require dirname(__DIR__) . '/layout/header.php';
?>

<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h2 class="text-lg font-medium app-text-secondary">Lista de Matérias</h2>
    <a href="<?= Security::e(Url::to('/admin/articles/create')) ?>" class="app-btn-primary px-4 py-2 rounded-md shadow-sm text-sm font-semibold inline-flex items-center gap-1.5">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Novo Artigo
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
    <!-- Versão Desktop (Tabela) -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="min-w-full divide-y app-border">
            <thead class="app-table-head">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Título</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Autor</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Data</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="app-table-body divide-y app-border">
                <?php if (empty($articles)): ?>
                    <tr><td colspan="5" class="px-6 py-8 text-center app-text-muted">Nenhum artigo encontrado.</td></tr>
                <?php else: ?>
                    <?php foreach ($articles as $article): ?>
                        <tr class="app-table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium app-text-primary truncate max-w-xs" title="<?= Security::e($article['title']) ?>">
                                    <?= Security::e($article['title']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm app-text-muted">
                                <?= Security::e($article['author_name'] ?? '—') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($article['is_published'])): ?>
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full app-badge-success">Publicado</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full app-badge-warning">Rascunho</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm app-text-muted">
                                <?= Security::e(date('d/m/Y H:i', strtotime($article['created_at']))) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="<?= Security::e(Url::to('/admin/articles/edit') . '?id=' . (int) $article['id']) ?>"
                                   class="inline-flex items-center app-badge-soft px-3 py-1 rounded mr-2 hover:opacity-85 transition">
                                    <i class="fa-solid fa-edit mr-1" aria-hidden="true"></i> Editar
                                </a>
                                <a href="<?= Security::e(Url::to('/admin/articles/delete') . '?id=' . (int) $article['id'] . '&csrf_token=' . urlencode(Security::csrfToken())) ?>"
                                   data-confirm-message="Tem certeza que deseja excluir o artigo selecionado?"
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

    <!-- Versão Mobile/Tablet (Cards) -->
    <div class="block lg:hidden divide-y app-border">
        <?php if (empty($articles)): ?>
            <div class="p-6 text-center app-text-muted">Nenhum artigo encontrado.</div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="p-4 app-surface">
                    <div class="flex justify-between items-start gap-3 mb-2">
                        <h3 class="text-base font-bold app-text-primary leading-tight flex-1">
                            <?= Security::e($article['title']) ?>
                        </h3>
                        <?php if (!empty($article['is_published'])): ?>
                            <span class="px-2 py-1 inline-flex text-xs leading-none font-semibold rounded-full app-badge-success flex-shrink-0">Publicado</span>
                        <?php else: ?>
                            <span class="px-2 py-1 inline-flex text-xs leading-none font-semibold rounded-full app-badge-warning flex-shrink-0">Rascunho</span>
                        <?php endif; ?>
                    </div>

                    <div class="text-xs app-text-muted mb-4 flex items-center gap-3">
                        <span><i class="fa-solid fa-user mr-1" aria-hidden="true"></i> <?= Security::e($article['author_name'] ?? '—') ?></span>
                        <span><i class="fa-solid fa-calendar mr-1" aria-hidden="true"></i> <?= Security::e(date('d/m/Y', strtotime($article['created_at']))) ?></span>
                    </div>

                    <div class="flex gap-2 pt-3 border-t app-border">
                        <a href="<?= Security::e(Url::to('/admin/articles/edit') . '?id=' . (int) $article['id']) ?>"
                           class="flex-1 text-center app-badge-soft py-2 rounded-md text-sm font-medium transition hover:opacity-85">
                            <i class="fa-solid fa-edit mr-1" aria-hidden="true"></i> Editar
                        </a>
                        <a href="<?= Security::e(Url::to('/admin/articles/delete') . '?id=' . (int) $article['id'] . '&csrf_token=' . urlencode(Security::csrfToken())) ?>"
                           data-confirm-message="Tem certeza que deseja excluir o artigo selecionado?"
                           class="flex-1 text-center app-badge-danger py-2 rounded-md text-sm font-medium transition hover:opacity-85">
                            <i class="fa-solid fa-trash mr-1" aria-hidden="true"></i> Excluir
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

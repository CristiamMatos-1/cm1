<?php
use Core\Security;
use Core\Url;

$adminActive = 'pages';
$adminHeading = 'Editar Página Institucional';
$adminBackUrl = Url::to('/admin/pages');
$useTinyMce = true;
require dirname(__DIR__) . '/layout/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<form action="<?= Security::e(Url::to('/admin/pages/update')) ?>" method="POST" class="app-card rounded-lg p-6">
    <?= Security::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $page['id'] ?>">

    <div class="mb-6">
        <label for="title" class="block text-sm font-medium app-label mb-2">Título da Página</label>
        <input type="text" name="title" id="title" required value="<?= Security::e($page['title']) ?>"
               class="app-input block w-full sm:text-sm p-2.5">
    </div>

    <div class="mb-6">
        <label for="content-editor" class="block text-sm font-medium app-label mb-2">Conteúdo HTML</label>
        <textarea name="content" id="content-editor"><?= Security::e($page['content']) ?></textarea>
    </div>

    <div class="mb-6 flex items-center">
        <input id="is_published" name="is_published" type="checkbox" <?= !empty($page['is_published']) ? 'checked' : '' ?> class="h-4 w-4 rounded">
        <label for="is_published" class="ml-2 block text-sm app-text-primary">
            Página visível publicamente (Publicada)
        </label>
    </div>

    <div class="flex justify-end gap-3">
        <a href="<?= Security::e(Url::to('/admin/pages')) ?>" class="app-btn-secondary px-5 py-2.5 rounded-md text-sm font-medium">
            Cancelar
        </a>
        <button type="submit" class="app-btn-primary px-6 py-2.5 rounded-md text-sm font-semibold shadow-sm">
            Atualizar Página
        </button>
    </div>
</form>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

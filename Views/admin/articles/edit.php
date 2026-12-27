<?php
use Core\Security;
use Core\Url;

$adminActive = 'articles';
$adminHeading = 'Editar Artigo';
$adminBackUrl = Url::to('/admin/articles');
$useTinyMce = true;
require dirname(__DIR__) . '/layout/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<form action="<?= Security::e(Url::to('/admin/articles/update')) ?>" method="POST" enctype="multipart/form-data" class="app-card rounded-lg p-6">
    <?= Security::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">

    <div class="mb-6">
        <label for="title" class="block text-sm font-medium app-label mb-2">Título da Matéria</label>
        <input type="text" name="title" id="title" required value="<?= Security::e($article['title']) ?>"
               class="app-input block w-full sm:text-sm p-2.5">
    </div>

    <div class="mb-6">
        <label for="featured_image" class="block text-sm font-medium app-label mb-2">Imagem de Destaque</label>
        <?php if (!empty($article['featured_image'])): ?>
            <div class="mb-3">
                <img src="<?= Security::e(Url::upload($article['featured_image'])) ?>" alt="Imagem atual" class="w-32 h-auto rounded shadow-sm border app-border">
            </div>
        <?php endif; ?>
        <input type="file" name="featured_image" id="featured_image" accept="image/jpeg, image/png, image/webp"
               class="app-file-input block w-full text-sm">
        <p class="text-xs app-text-muted mt-1">Formatos permitidos: JPG, PNG, WEBP. Tamanho máximo: 10MB. Deixe em branco para manter a imagem atual.</p>
    </div>

    <div class="mb-6">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
            <label for="content-editor" class="block text-sm font-medium app-label">Conteúdo</label>
            <button type="button" id="btn-ai-generate"
                    data-ai-endpoint="<?= Security::e(Url::to('/admin/articles/generate-ai')) ?>"
                    data-csrf="<?= Security::e(Security::csrfToken()) ?>"
                    class="text-sm app-badge-soft px-3 py-1.5 rounded border app-border inline-flex items-center gap-1.5 font-medium hover:opacity-85 transition">
                <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>
                <span id="btn-ai-text">Reescrever com IA</span>
            </button>
        </div>
        <textarea name="content" id="content-editor"><?= Security::e($article['content']) ?></textarea>
    </div>

    <div class="mb-6 flex items-center">
        <input id="is_published" name="is_published" type="checkbox" <?= !empty($article['is_published']) ? 'checked' : '' ?> class="h-4 w-4 rounded">
        <label for="is_published" class="ml-2 block text-sm app-text-primary">
            Publicado
        </label>
    </div>

    <div class="flex justify-end gap-3">
        <a href="<?= Security::e(Url::to('/admin/articles')) ?>" class="app-btn-secondary px-5 py-2.5 rounded-md text-sm font-medium">
            Cancelar
        </a>
        <button type="submit" class="app-btn-primary px-6 py-2.5 rounded-md text-sm font-semibold shadow-sm">
            Atualizar Matéria
        </button>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btnAi = document.getElementById('btn-ai-generate');
        var btnAiText = document.getElementById('btn-ai-text');
        var titleInput = document.getElementById('title');
        if (!btnAi || !btnAiText || !titleInput) return;

        btnAi.addEventListener('click', async function () {
            var topic = titleInput.value.trim();
            if (!topic) {
                alert('Por favor, preencha o Título da Matéria primeiro.');
                titleInput.focus();
                return;
            }
            if (!confirm('Reescrever artigo com IA sobre o tema: "' + topic + '"? Isso substituirá o conteúdo atual.')) {
                return;
            }

            btnAi.disabled = true;
            btnAi.classList.add('opacity-50', 'cursor-not-allowed');
            btnAiText.textContent = 'Gerando...';

            try {
                var response = await fetch(btnAi.dataset.aiEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': btnAi.dataset.csrf || ''
                    },
                    body: JSON.stringify({ topic: topic, csrf_token: btnAi.dataset.csrf || '' })
                });
                var data = await response.json();
                if (data.success && typeof tinymce !== 'undefined' && tinymce.get('content-editor')) {
                    tinymce.get('content-editor').setContent(data.content);
                } else {
                    alert('Erro ao gerar: ' + (data.message || 'Desconhecido'));
                }
            } catch (_error) {
                alert('Erro de comunicação com o servidor.');
            } finally {
                btnAi.disabled = false;
                btnAi.classList.remove('opacity-50', 'cursor-not-allowed');
                btnAiText.textContent = 'Reescrever com IA';
            }
        });
    });
</script>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

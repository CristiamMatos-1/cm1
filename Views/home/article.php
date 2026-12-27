<?php
use Core\Security;
use Core\Url;

require dirname(__DIR__) . '/layout/header.php';
$shareUrl = Url::currentUrl();
?>

<!-- Header do Artigo -->
<section class="app-hero-dark py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="app-hero-muted font-semibold mb-4 uppercase tracking-wider text-sm">
            <time datetime="<?= Security::e(date('Y-m-d', strtotime($article['created_at']))) ?>">
                <?= Security::e(date('d M, Y', strtotime($article['created_at']))) ?>
            </time>
            <?php if (!empty($article['author_name'])): ?>
                &bull; Publicado por <?= Security::e($article['author_name']) ?>
            <?php endif; ?>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-6 leading-tight">
            <?= Security::e($article['title']) ?>
        </h1>
    </div>
</section>

<!-- Imagem de Destaque -->
<?php if (!empty($article['featured_image'])): ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
    <img src="<?= Security::e(Url::upload($article['featured_image'])) ?>"
         alt="<?= Security::e($article['title']) ?>"
         class="w-full h-auto max-h-[500px] object-cover rounded-xl shadow-2xl border app-border"
         decoding="async">
</div>
<?php endif; ?>

<!-- Conteúdo do Artigo -->
<section class="py-12 app-surface">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="app-prose mx-auto">
            <?= Security::sanitizeHtml((string) $article['content']) ?>
        </article>

        <!-- Navegação de Retorno -->
        <div class="mt-12 pt-8 border-t app-border flex flex-col sm:flex-row gap-4 justify-between items-center">
            <a href="<?= Security::e(Url::to('/materias')) ?>" class="app-link hover:underline font-medium flex items-center gap-2 transition">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar para Matérias
            </a>
            <div class="flex items-center gap-4">
                <span class="app-text-muted font-medium text-sm">Compartilhe:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Compartilhar no Facebook"
                   class="text-blue-600 dark:text-blue-400 hover:opacity-80 transition">
                    <i class="fa-brands fa-facebook text-xl" aria-hidden="true"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($article['title']) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Compartilhar no X/Twitter"
                   class="text-sky-500 dark:text-sky-400 hover:opacity-80 transition">
                    <i class="fa-brands fa-twitter text-xl" aria-hidden="true"></i>
                </a>
                <a href="https://api.whatsapp.com/send?text=<?= urlencode($article['title'] . ' - ' . $shareUrl) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Compartilhar no WhatsApp"
                   class="text-emerald-600 dark:text-emerald-400 hover:opacity-80 transition">
                    <i class="fa-brands fa-whatsapp text-xl" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

<?php
use Core\Security;
use Core\Url;

require dirname(__DIR__) . '/layout/header.php';
?>

<!-- Hero Section -->
<section class="app-hero py-14 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
            Matérias e Novidades
        </h1>
        <p class="text-lg md:text-xl app-hero-muted max-w-2xl mx-auto">
            Acompanhe nossos últimos artigos, tendências de tecnologia e atualizações.
        </p>
    </div>
</section>

<!-- Listagem de Matérias -->
<section class="py-16 app-surface-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <?php if (!empty($articles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($articles as $article): ?>
                    <article class="app-card app-card-hover rounded-lg overflow-hidden flex flex-col h-full">
                        <?php if (!empty($article['featured_image'])): ?>
                            <img src="<?= Security::e(Url::upload($article['featured_image'])) ?>"
                                 alt="<?= Security::e($article['title']) ?>"
                                 class="w-full h-56 object-cover"
                                 loading="lazy"
                                 decoding="async">
                        <?php else: ?>
                            <div class="w-full h-56 app-surface-muted flex items-center justify-center app-text-muted">
                                <i class="fa-solid fa-image text-5xl" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>

                        <div class="p-6 flex flex-col flex-grow">
                            <time class="text-xs app-link font-semibold mb-2 uppercase tracking-wide" datetime="<?= Security::e(date('Y-m-d', strtotime($article['created_at']))) ?>">
                                <?= Security::e(date('d M, Y', strtotime($article['created_at']))) ?>
                            </time>
                            <h2 class="text-xl font-bold app-text-primary mb-3 line-clamp-2">
                                <?= Security::e($article['title']) ?>
                            </h2>
                            <p class="app-text-secondary mb-4 line-clamp-3 flex-grow">
                                <?= Security::e(trim(strip_tags((string) $article['content']))) ?>
                            </p>
                            <div class="mt-auto pt-4 border-t app-border">
                                <a href="<?= Security::e(Url::to('/artigo') . '?slug=' . urlencode($article['slug'])) ?>"
                                   class="app-link font-semibold hover:underline flex items-center gap-1 transition-colors">
                                    Ler matéria completa <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center app-text-muted py-16 app-card rounded-lg">
                <i class="fa-solid fa-newspaper text-5xl mb-4" aria-hidden="true"></i>
                <h2 class="text-xl font-medium app-text-primary mb-2">Nenhuma matéria publicada ainda.</h2>
                <p>Volte em breve para conferir as novidades!</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
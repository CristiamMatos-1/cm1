<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<section class="app-hero py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">Matérias e Novidades</h1>
        <p class="text-lg md:text-xl app-hero-muted max-w-2xl mx-auto">
            Acompanhe nossos últimos artigos, estudos e atualizações de <?= e($globalCompanyName ?? 'Cristiam Matos') ?>.
        </p>
    </div>
</section>

<section class="py-16 app-surface-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!empty($articles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($articles as $article): ?>
                    <?php
                    $cover = article_cover($article, $globalCompanyLogo ?? '');
                    $coverClass = !empty($article['featured_image'])
                        ? 'w-full h-56 object-cover'
                        : 'w-full h-56 object-contain app-surface-muted p-8';
                    ?>
                    <article class="app-card app-card-hover rounded-lg overflow-hidden flex flex-col h-full">
                        <?php if ($cover !== ''): ?>
                            <img src="<?= asset($cover) ?>" alt="<?= e($article['title']) ?>" loading="lazy" decoding="async" class="<?= e($coverClass) ?>">
                        <?php else: ?>
                            <div class="w-full h-56 app-surface-muted flex items-center justify-center app-text-muted">
                                <i class="fa-solid fa-image text-5xl" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="text-xs app-link font-semibold mb-2 uppercase tracking-wide">
                                <?= date('d M, Y', strtotime($article['created_at'])) ?>
                            </div>
                            <h2 class="text-xl font-bold app-text-primary mb-3 line-clamp-2"><?= e($article['title']) ?></h2>
                            <p class="app-text-secondary mb-4 line-clamp-3 flex-grow"><?= e(plain_excerpt($article['content'])) ?></p>
                            <div class="mt-auto pt-4 border-t app-border">
                                <a href="<?= url('artigo', ['slug' => $article['slug']]) ?>" class="app-link font-semibold inline-flex items-center gap-1 transition-colors hover:underline">
                                    Ler matéria completa <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center app-text-muted py-16 app-card rounded-lg">
                <i class="fa-solid fa-newspaper text-5xl mb-4 opacity-50" aria-hidden="true"></i>
                <h2 class="text-xl font-medium app-text-primary mb-2">Nenhuma matéria publicada ainda.</h2>
                <p>Volte em breve para conferir as novidades!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

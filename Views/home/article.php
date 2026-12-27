<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<section class="app-hero-dark py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="app-hero-muted font-semibold mb-4 uppercase tracking-wider text-sm">
            <?= date('d M, Y', strtotime($article['created_at'])) ?>
            <?php if (!empty($article['author_name'])): ?>
                • Publicado por <?= e($article['author_name']) ?>
            <?php endif; ?>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-6"><?= e($article['title']) ?></h1>
    </div>
</section>

<?php
$cover = article_cover($article, $globalCompanyLogo ?? '');
$hasFeatured = !empty($article['featured_image']);
?>
<?php if ($cover !== ''): ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
    <img src="<?= asset($cover) ?>" alt="<?= e($article['title']) ?>" decoding="async" class="w-full h-auto max-h-[500px] rounded-xl shadow-2xl <?= $hasFeatured ? 'object-cover' : 'object-contain app-card p-10 max-h-64' ?>">
</div>
<?php endif; ?>

<section class="py-12 app-surface">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="app-prose mx-auto text-justify [&_p]:text-justify [&_li]:text-justify">
            <?= \Core\HtmlContent::normalize((string) $article['content']) ?>
        </div>
        <div class="mt-12 pt-8 border-t app-border flex justify-between items-center flex-wrap gap-4">
            <a href="<?= url('materias') ?>" class="app-link font-medium inline-flex items-center gap-2 transition hover:underline">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar para Matérias
            </a>
            <div class="flex gap-4 items-center">
                <span class="app-text-muted font-medium">Compartilhe:</span>
                <?php $shareUrl = urlencode(\Config\App::absoluteUrl('artigo', ['slug' => $article['slug']])); ?>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener noreferrer" class="app-link" aria-label="Compartilhar no Facebook"><i class="fa-brands fa-facebook text-xl" aria-hidden="true"></i></a>
                <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= urlencode($article['title']) ?>" target="_blank" rel="noopener noreferrer" class="app-link" aria-label="Compartilhar no X/Twitter"><i class="fa-brands fa-twitter text-xl" aria-hidden="true"></i></a>
                <a href="https://api.whatsapp.com/send?text=<?= urlencode($article['title'] . ' - ' . \Config\App::absoluteUrl('artigo', ['slug' => $article['slug']])) ?>" target="_blank" rel="noopener noreferrer" class="text-green-600 hover:text-green-500" aria-label="Compartilhar no WhatsApp"><i class="fa-brands fa-whatsapp text-xl" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

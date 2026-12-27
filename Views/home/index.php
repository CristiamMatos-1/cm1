<?php
use Core\Security;
use Core\Url;

require dirname(__DIR__) . '/layout/header.php';
?>

<!-- Hero Section -->
<section class="app-hero py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center md:text-left md:w-2/3">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight mb-4 leading-tight">
                <?= Security::e($heroTitle ?? 'Inovação e Tecnologia para o seu Negócio') ?>
            </h1>
            <p class="text-lg md:text-xl app-hero-muted mb-8 leading-relaxed">
                <?= Security::e($heroSubtitle ?? 'Entregamos soluções de ponta, desenvolvimento de sistemas e infraestrutura moderna para impulsionar o seu sucesso no mundo digital.') ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <?php if (!empty(trim($heroBtn1Text ?? ''))): ?>
                    <a href="<?= Security::e(Security::sanitizeUrl($heroBtn1Link ?? '#', '#')) ?>"
                       class="bg-white text-slate-900 font-bold py-3 px-8 rounded-md hover:bg-slate-100 transition shadow-lg text-center">
                        <?= Security::e($heroBtn1Text) ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty(trim($heroBtn2Text ?? ''))): ?>
                    <a href="<?= Security::e(Security::sanitizeUrl($heroBtn2Link ?? '#', '#')) ?>"
                       class="bg-transparent border-2 border-white text-white font-bold py-3 px-8 rounded-md hover:bg-white hover:text-slate-900 transition text-center">
                        <?= Security::e($heroBtn2Text) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Seção de Artigos / Matérias Recentes -->
<section class="py-16 app-surface-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold app-text-primary"><?= Security::e($articlesSectionTitle ?? 'Nossas Últimas Matérias') ?></h2>
            <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
        </div>

        <?php if (!empty($articles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($articles as $article): ?>
                    <article class="app-card app-card-hover rounded-lg overflow-hidden flex flex-col">
                        <?php if (!empty($article['featured_image'])): ?>
                            <img src="<?= Security::e(Url::upload($article['featured_image'])) ?>"
                                 alt="<?= Security::e($article['title']) ?>"
                                 class="w-full h-48 object-cover"
                                 loading="lazy"
                                 decoding="async">
                        <?php else: ?>
                            <div class="w-full h-48 app-surface-muted flex items-center justify-center app-text-muted">
                                <i class="fa-solid fa-image text-4xl" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>

                        <div class="p-6 flex flex-col flex-grow">
                            <time class="text-xs app-link font-semibold mb-2 uppercase tracking-wide" datetime="<?= Security::e(date('Y-m-d', strtotime($article['created_at']))) ?>">
                                <?= Security::e(date('d M, Y', strtotime($article['created_at']))) ?>
                            </time>
                            <h3 class="text-xl font-bold app-text-primary mb-3 line-clamp-2">
                                <?= Security::e($article['title']) ?>
                            </h3>
                            <p class="app-text-secondary mb-4 line-clamp-3 flex-grow">
                                <?= Security::e(trim(strip_tags((string) $article['content']))) ?>
                            </p>
                            <a href="<?= Security::e(Url::to('/artigo') . '?slug=' . urlencode($article['slug'])) ?>"
                               class="app-link font-semibold hover:underline flex items-center gap-1 mt-auto">
                                Ler mais <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center app-text-muted py-8 app-card rounded-lg">
                <i class="fa-solid fa-newspaper text-4xl mb-3" aria-hidden="true"></i>
                <p>Nenhuma matéria publicada ainda.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Seção de Destaques / YouTube -->
<section class="py-16 app-surface border-t app-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold app-text-primary"><?= Security::e($newsSectionTitle ?? 'Últimas Novidades') ?></h2>
            <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <h3 class="text-2xl font-bold mb-4 app-text-primary"><?= Security::e($youtubeSectionTitle ?? 'Acompanhe nosso Canal') ?></h3>
                <p class="app-text-secondary mb-6 leading-relaxed">
                    <?= Security::e($youtubeSectionSubtitle ?? 'Fique por dentro das últimas tendências de tecnologia, tutoriais e novidades diretamente no nosso canal do YouTube.') ?>
                </p>
                <?php
                $subscribeLink = !empty($youtubeChannelId)
                    ? 'https://www.youtube.com/channel/' . urlencode($youtubeChannelId) . '?sub_confirmation=1'
                    : '#';
                ?>
                <a href="<?= Security::e($subscribeLink) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="app-link font-semibold hover:underline inline-flex items-center gap-2">
                    <i class="fa-brands fa-youtube text-red-600 text-xl" aria-hidden="true"></i>
                    <span>Inscreva-se agora</span>
                </a>
            </div>

            <!-- Integração YouTube -->
            <div class="app-surface-muted rounded-xl aspect-video flex items-center justify-center shadow-inner relative overflow-hidden border app-border">
                <?php if (!empty($latestVideoId)): ?>
                    <iframe width="100%"
                            height="100%"
                            src="https://www.youtube.com/embed/<?= Security::e($latestVideoId) ?>"
                            title="Vídeo mais recente no YouTube"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            class="absolute inset-0 w-full h-full border-0"></iframe>
                <?php elseif (!empty($youtubeChannelId)): ?>
                    <?php $uploadPlaylistId = 'UU' . substr($youtubeChannelId, 2); ?>
                    <iframe width="100%"
                            height="100%"
                            src="https://www.youtube.com/embed/videoseries?list=<?= Security::e($uploadPlaylistId) ?>"
                            title="Playlist mais recente no YouTube"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            class="absolute inset-0 w-full h-full border-0"></iframe>
                <?php else: ?>
                    <i class="fa-brands fa-youtube text-6xl app-text-muted" aria-hidden="true"></i>
                    <div class="absolute bottom-4 left-4 bg-black/75 text-white px-3 py-1 rounded text-sm font-medium">
                        Configure o Canal no Painel
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

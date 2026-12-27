<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<?php
$banners = $banners ?? [];
$bannerCount = count($banners);
?>
<?php if ($bannerCount > 0): ?>
<section id="home-banners" class="relative bg-slate-950 overflow-hidden" aria-roledescription="carrossel" aria-label="Banners em destaque">
    <div class="relative w-full aspect-[16/9] sm:aspect-[16/7] lg:aspect-[20/7] max-h-[520px] bg-slate-950">
        <?php foreach ($banners as $index => $banner): ?>
            <?php
                $title = trim((string) ($banner['title'] ?? ''));
                $link = trim((string) ($banner['link_url'] ?? ''));
                $isExternal = preg_match('~^https?://~i', $link) === 1;
                $bannerSrc = asset($banner['image_path']);
            ?>
            <div class="banner-slide absolute inset-0 overflow-hidden <?= $index === 0 ? '' : 'hidden' ?>" data-slide="<?= (int) $index ?>">
                <?php if ($link !== ''): ?>
                    <a href="<?= e($link) ?>" class="relative block h-full w-full" <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                <?php endif; ?>
                    <!-- Fundo ambiente desfocado para manter todos os banners no mesmo padrão visual sem cortar bordas -->
                    <img src="<?= $bannerSrc ?>" alt="" aria-hidden="true" <?= $index > 0 ? 'loading="lazy"' : '' ?> decoding="async" class="absolute inset-0 h-full w-full object-cover scale-110 blur-2xl opacity-45 pointer-events-none select-none">
                    <!-- Imagem principal 100% visível (object-contain) preservando todos os textos escritos no banner -->
                    <img src="<?= $bannerSrc ?>" alt="<?= e($title !== '' ? $title : 'Banner em destaque') ?>" <?= $index > 0 ? 'loading="lazy"' : 'fetchpriority="high"' ?> decoding="async" class="relative z-[1] h-full w-full object-contain object-center">
                    <?php if ($title !== ''): ?>
                        <div class="absolute inset-x-0 bottom-0 z-[2] bg-gradient-to-t from-black/80 via-black/45 to-transparent px-6 py-4 md:px-10 md:py-6">
                            <p class="text-white text-lg md:text-2xl font-bold max-w-4xl drop-shadow"><?= e($title) ?></p>
                        </div>
                    <?php endif; ?>
                <?php if ($link !== ''): ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if ($bannerCount > 1): ?>
        <button type="button" data-prev class="absolute left-3 top-1/2 -translate-y-1/2 z-10 bg-black/55 hover:bg-black/80 text-white w-10 h-10 rounded-full transition shadow-md" aria-label="Banner anterior">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" data-next class="absolute right-3 top-1/2 -translate-y-1/2 z-10 bg-black/55 hover:bg-black/80 text-white w-10 h-10 rounded-full transition shadow-md" aria-label="Próximo banner">
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>
        <div class="absolute bottom-3 left-0 right-0 z-10 flex justify-center gap-2">
            <?php for ($i = 0; $i < $bannerCount; $i++): ?>
                <button type="button" data-dot="<?= $i ?>" class="w-2.5 h-2.5 rounded-full shadow <?= $i === 0 ? 'bg-white' : 'bg-white/40' ?>" aria-label="Ir para o banner <?= $i + 1 ?>"></button>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>
<?php if ($bannerCount > 1): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('home-banners');
    if (!root) return;
    const slides = Array.from(root.querySelectorAll('[data-slide]'));
    if (slides.length < 2) return;
    let current = 0;
    let timer = null;
    const show = (n) => {
        current = (n + slides.length) % slides.length;
        slides.forEach((el, idx) => el.classList.toggle('hidden', idx !== current));
        root.querySelectorAll('[data-dot]').forEach((dot, idx) => {
            dot.classList.toggle('bg-white', idx === current);
            dot.classList.toggle('bg-white/40', idx !== current);
        });
    };
    const stop = () => { if (timer) { clearInterval(timer); timer = null; } };
    const start = () => {
        stop();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        timer = setInterval(() => show(current + 1), 5000);
    };
    root.querySelector('[data-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    root.querySelector('[data-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    root.querySelectorAll('[data-dot]').forEach((dot) => {
        dot.addEventListener('click', () => { show(Number(dot.getAttribute('data-dot'))); start(); });
    });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    start();
});
</script>
<?php endif; ?>
<?php endif; ?>

<?php if (!empty(trim($heroTitle ?? '')) || !empty(trim($heroSubtitle ?? '')) || !empty(trim($heroBtn1Text ?? '')) || !empty(trim($heroBtn2Text ?? ''))): ?>
<section class="app-hero py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center md:text-left md:w-2/3">
            <?php if (!empty(trim($heroTitle ?? ''))): ?>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
                    <?= e($heroTitle) ?>
                </h1>
            <?php endif; ?>
            <?php if (!empty(trim($heroSubtitle ?? ''))): ?>
                <p class="text-lg md:text-xl app-hero-muted mb-8">
                    <?= e($heroSubtitle) ?>
                </p>
            <?php endif; ?>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <?php if (!empty(trim($heroBtn1Text ?? ''))): ?>
                    <a href="<?= e($heroBtn1Link ?? '#') ?>" class="bg-white text-slate-900 font-bold py-3 px-8 rounded-md hover:bg-slate-100 transition shadow-lg text-center">
                        <?= e($heroBtn1Text) ?>
                    </a>
                <?php endif; ?>
                <?php if (!empty(trim($heroBtn2Text ?? ''))): ?>
                    <a href="<?= e($heroBtn2Link ?? '#') ?>" class="bg-transparent border-2 border-white text-white font-bold py-3 px-8 rounded-md hover:bg-white hover:text-slate-900 transition text-center">
                        <?= e($heroBtn2Text) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-16 app-surface-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold app-text-primary"><?= e($articlesSectionTitle ?? 'Nossas Últimas Matérias') ?></h2>
            <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
        </div>

        <?php if (!empty($articles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($articles as $article): ?>
                    <?php
                    $cover = article_cover($article, $globalCompanyLogo ?? '');
                    $hasFeatured = !empty($article['featured_image']);
                    $coverClass = $hasFeatured
                        ? 'w-full h-48 object-cover'
                        : 'w-full h-48 object-contain app-surface-muted p-6';
                    ?>
                    <article class="app-card app-card-hover rounded-lg overflow-hidden flex flex-col h-full">
                        <?php if ($cover !== ''): ?>
                            <img src="<?= asset($cover) ?>" alt="<?= e($article['title']) ?>" loading="lazy" decoding="async" class="<?= e($coverClass) ?>">
                        <?php else: ?>
                            <div class="w-full h-48 app-surface-muted flex items-center justify-center app-text-muted">
                                <i class="fa-solid fa-image text-4xl" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="text-xs app-link font-semibold mb-2 uppercase tracking-wide">
                                <?= date('d M, Y', strtotime($article['created_at'])) ?>
                            </div>
                            <h3 class="text-xl font-bold app-text-primary mb-3 line-clamp-2"><?= e($article['title']) ?></h3>
                            <p class="app-text-secondary mb-4 line-clamp-3 flex-grow"><?= e(plain_excerpt($article['content'])) ?></p>
                            <div class="mt-auto pt-3 border-t app-border">
                                <a href="<?= url('artigo', ['slug' => $article['slug']]) ?>" class="app-link font-semibold hover:underline inline-flex items-center gap-1">
                                    Ler mais <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center app-text-muted py-12 app-card rounded-lg">
                <i class="fa-solid fa-newspaper text-4xl mb-3" aria-hidden="true"></i>
                <p>Nenhuma matéria publicada ainda.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
$homeVideo = $homeVideo ?? ['visible' => false, 'title' => '', 'subtitle' => '', 'player' => 'none', 'channelUrl' => ''];
$newsSectionTitle = trim($newsSectionTitle ?? '');
$newsPages = $newsPages ?? [];
$showNewsLinks = !empty($newsPages);
$showVideoSection = !empty($homeVideo['visible']) || $newsSectionTitle !== '' || $showNewsLinks;
$newsHeading = $newsSectionTitle !== '' ? $newsSectionTitle : 'Últimas Novidades';
?>
<?php if ($showVideoSection): ?>
<section class="py-16 app-surface border-t app-border" id="ultimas-novidades">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($newsSectionTitle !== '' || $showNewsLinks): ?>
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold app-text-primary"><?= e($newsHeading) ?></h2>
                <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
            </div>
        <?php endif; ?>

        <?php if ($showNewsLinks): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 <?= (!empty($homeVideo['visible'])) ? 'mb-12' : '' ?>">
                <?php foreach ($newsPages as $np): ?>
                    <a href="<?= url('pagina', ['slug' => $np['slug']]) ?>" class="group block app-card app-card-hover rounded-lg p-6">
                        <h3 class="text-lg font-bold app-text-primary group-hover:underline transition-colors"><?= e($np['title']) ?></h3>
                        <p class="mt-2 text-sm app-text-secondary line-clamp-3"><?= e(plain_excerpt($np['content'] ?? '', 140)) ?></p>
                        <span class="inline-flex items-center gap-1 mt-4 text-sm font-semibold app-link">
                            Saiba mais <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($homeVideo['visible']) || $homeVideo['title'] !== '' || $homeVideo['subtitle'] !== ''): ?>
        <div class="grid grid-cols-1 <?= ($homeVideo['player'] ?? 'none') !== 'none' ? 'md:grid-cols-2' : '' ?> gap-8 items-center">
            <?php if ($homeVideo['title'] !== '' || $homeVideo['subtitle'] !== '' || $homeVideo['channelUrl'] !== ''): ?>
            <div>
                <?php if ($homeVideo['title'] !== ''): ?>
                    <h3 class="text-2xl font-bold mb-4 app-text-primary"><?= e($homeVideo['title']) ?></h3>
                <?php endif; ?>
                <?php if ($homeVideo['subtitle'] !== ''): ?>
                    <p class="app-text-secondary mb-6 leading-relaxed"><?= e($homeVideo['subtitle']) ?></p>
                <?php endif; ?>
                <?php if ($homeVideo['channelUrl'] !== ''): ?>
                    <a href="<?= e($homeVideo['channelUrl']) ?>" target="_blank" rel="noopener noreferrer" class="app-link font-semibold hover:underline inline-flex items-center gap-2">
                        <i class="fa-brands fa-youtube text-red-500 text-xl" aria-hidden="true"></i> Inscreva-se agora
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (($homeVideo['player'] ?? 'none') === 'mp4'): ?>
                <div class="bg-black rounded-xl aspect-video shadow-inner relative overflow-hidden">
                    <video class="absolute inset-0 w-full h-full" controls playsinline preload="metadata" src="<?= e($homeVideo['mp4Url']) ?>">
                        Seu navegador não reproduz vídeo MP4.
                    </video>
                </div>
            <?php elseif (($homeVideo['player'] ?? 'none') === 'youtube'): ?>
                <div class="app-surface-muted rounded-xl aspect-video shadow-inner relative overflow-hidden">
                    <iframe width="100%" height="100%" loading="lazy" src="https://www.youtube.com/embed/<?= e($homeVideo['youtubeVideoId']) ?>" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>
                </div>
            <?php elseif (($homeVideo['player'] ?? 'none') === 'youtube_channel'): ?>
                <?php $uploadPlaylistId = 'UU' . substr($homeVideo['youtubeChannelId'], 2); ?>
                <div class="app-surface-muted rounded-xl aspect-video shadow-inner relative overflow-hidden">
                    <iframe width="100%" height="100%" loading="lazy" src="https://www.youtube.com/embed/videoseries?list=<?= e($uploadPlaylistId) ?>" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

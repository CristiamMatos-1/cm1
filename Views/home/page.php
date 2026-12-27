<?php
use Core\Security;

require dirname(__DIR__) . '/layout/header.php';
?>

<section class="app-surface-page py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl tracking-tight font-extrabold app-text-primary sm:text-4xl">
                <?= Security::e($pageTitle) ?>
            </h1>
            <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
        </div>

        <article class="app-card rounded-lg p-6 sm:p-8 app-prose max-w-none">
            <?= Security::sanitizeHtml((string) $content) ?>
        </article>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
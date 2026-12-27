<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="app-surface-page py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl tracking-tight font-extrabold app-text-primary sm:text-4xl">
                <?= e($pageTitle) ?>
            </h1>
            <div class="w-24 h-1 app-divider mx-auto mt-4 rounded"></div>
        </div>
        <div class="app-card rounded-lg p-6 sm:p-8 app-prose max-w-none text-justify [&_p]:text-justify [&_li]:text-justify">
            <?= \Core\HtmlContent::normalize((string) $content) ?>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>

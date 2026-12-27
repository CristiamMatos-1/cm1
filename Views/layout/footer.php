<?php
use Core\Security;
use Core\Url;

$footerAboutText = 'Soluções em tecnologia da informação. Trazendo inovação e estabilidade para o seu negócio.';
try {
    if (isset($globalSetting) && $globalSetting instanceof \Models\Setting) {
        $footerAboutText = $globalSetting->get('footer_about_text', $footerAboutText);
    } else {
        $footerAboutText = (new \Models\Setting())->get('footer_about_text', $footerAboutText);
    }
} catch (\Throwable $e) {
    // Mantém texto padrão em caso de indisponibilidade do banco
}
?>
    </main>

    <!-- Footer -->
    <footer class="app-footer pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Coluna 1 -->
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <?php if (!empty($globalCompanyLogo)): ?>
                            <img src="<?= Security::e(Url::upload($globalCompanyLogo)) ?>"
                                 alt="<?= Security::e($globalCompanyName ?? 'DevSolutio') ?>"
                                 class="h-8 w-auto object-contain bg-white p-1 rounded"
                                 loading="lazy"
                                 decoding="async">
                        <?php else: ?>
                            <div class="w-8 h-8 bg-white rounded flex items-center justify-center text-slate-900 font-bold">
                                <?= Security::e(mb_substr($globalCompanyName ?? 'D', 0, 1, 'UTF-8')) ?>
                            </div>
                        <?php endif; ?>
                        <span class="font-bold text-xl text-white"><?= Security::e($globalCompanyName ?? 'DevSolutio') ?></span>
                    </div>
                    <p class="app-footer-muted text-sm leading-relaxed">
                        <?= Security::e($footerAboutText) ?>
                    </p>
                </div>

                <!-- Coluna 2 -->
                <div>
                    <h2 class="text-lg font-semibold text-white mb-4 border-b app-footer-divider pb-2">Links Rápidos</h2>
                    <ul class="space-y-2 text-sm app-footer-muted">
                        <li><a href="<?= Security::e(Url::to('/')) ?>" class="hover:text-white transition-colors">Início</a></li>
                        <li><a href="<?= Security::e(Url::to('/materias')) ?>" class="hover:text-white transition-colors">Matérias</a></li>
                        <?php if (!empty($menuPages)): ?>
                            <?php $footerPages = array_slice($menuPages, 0, 4); ?>
                            <?php foreach ($footerPages as $mp): ?>
                                <li>
                                    <a href="<?= Security::e(Url::to('/pagina') . '?slug=' . urlencode($mp['slug'])) ?>" class="hover:text-white transition-colors">
                                        <?= Security::e($mp['title']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Coluna 3 -->
                <div>
                    <h2 class="text-lg font-semibold text-white mb-4 border-b app-footer-divider pb-2">Contato</h2>
                    <ul class="space-y-2 text-sm app-footer-muted">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <span><?= Security::e($contactEmail ?? 'contato@devsolutio.com.br') ?></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <span><?= Security::e($contactPhone ?? '(00) 0000-0000') ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t app-footer-divider mt-8 pt-8 text-center text-sm app-footer-muted">
                &copy; <?= date('Y') ?> <?= Security::e($globalCompanyName ?? 'DevSolutio') ?>. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <?php if (!empty($whatsappUrl)): ?>
    <a href="<?= Security::e(Security::sanitizeUrl($whatsappUrl, '#')) ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Conversar pelo WhatsApp"
       title="Conversar pelo WhatsApp"
       class="fixed bottom-6 right-6 bg-emerald-600 text-white w-14 h-14 rounded-full flex items-center justify-center text-3xl shadow-lg hover:bg-emerald-700 hover:-translate-y-1 transition-all z-50">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
    <?php endif; ?>

    <!-- Scripts Básicos -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('mobile-menu-btn');
            var menu = document.getElementById('mobile-menu');

            if (btn && menu) {
                var icon = btn.querySelector('i');
                btn.addEventListener('click', function () {
                    var isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    btn.setAttribute('aria-label', isHidden ? 'Abrir menu de navegação' : 'Fechar menu de navegação');
                    if (icon) {
                        icon.classList.toggle('fa-bars', isHidden);
                        icon.classList.toggle('fa-xmark', !isHidden);
                    }
                });
            }
        });
    </script>
</body>
</html>

<?php
use Core\Security;
use Core\Url;

$adminActive = 'settings';
$adminHeading = 'Configurações Gerais';
require __DIR__ . '/layout/header.php';
?>

<?php if (!empty($msg)): ?>
    <div class="app-alert-success p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($msg) ?></p>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="app-alert-danger p-4 mb-6 rounded text-sm" role="alert">
        <p><?= Security::e($error) ?></p>
    </div>
<?php endif; ?>

<form action="<?= Security::e(Url::to('/admin/settings/store')) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
    <?= Security::csrfField() ?>

    <!-- Identidade Visual -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 flex items-center gap-2">
            <i class="fa-solid fa-building app-link text-xl" aria-hidden="true"></i> Identidade Visual
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="company_name" class="block text-sm font-medium app-label mb-2">Nome da Empresa</label>
                <input type="text" name="company_name" id="company_name"
                       value="<?= Security::e($settings['company_name'] ?? 'DevSolutio') ?>"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
            <div>
                <label for="company_logo" class="block text-sm font-medium app-label mb-2">Logotipo da Empresa</label>
                <?php if (!empty($settings['company_logo'])): ?>
                    <div class="mb-3 flex items-center gap-4">
                        <img src="<?= Security::e(Url::upload($settings['company_logo'])) ?>" alt="Logo Atual" class="h-12 w-auto object-contain border app-border bg-white p-1 rounded">
                        <label class="inline-flex items-center text-sm text-red-600 dark:text-red-400 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="mr-2"> Remover Logo
                        </label>
                    </div>
                <?php endif; ?>
                <input type="file" name="company_logo" id="company_logo" accept="image/jpeg, image/png, image/webp"
                       class="app-file-input block w-full text-sm">
            </div>
        </div>
    </section>

    <!-- Textos da Página Inicial -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-orange-500 text-xl" aria-hidden="true"></i> Textos da Página Inicial (Frontend)
        </h2>

        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="hero_title" class="block text-sm font-medium app-label mb-2">Título Principal (Banner)</label>
                    <input type="text" name="hero_title" id="hero_title"
                           value="<?= Security::e($settings['hero_title'] ?? 'Inovação e Tecnologia para o seu Negócio') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="hero_subtitle" class="block text-sm font-medium app-label mb-2">Subtítulo (Banner)</label>
                    <textarea name="hero_subtitle" id="hero_subtitle" rows="2"
                              class="app-input block w-full sm:text-sm p-2.5"><?= Security::e($settings['hero_subtitle'] ?? 'Entregamos soluções de ponta, desenvolvimento de sistemas e infraestrutura moderna para impulsionar o seu sucesso no mundo digital.') ?></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4 border-t pt-4 app-border">
                <div>
                    <label for="hero_btn1_text" class="block text-sm font-medium app-label mb-2">Botão 1 - Texto <span class="text-xs app-text-muted font-normal">(Deixe vazio para ocultar)</span></label>
                    <input type="text" name="hero_btn1_text" id="hero_btn1_text"
                           value="<?= Security::e($settings['hero_btn1_text'] ?? 'Conheça a Empresa') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="hero_btn1_link" class="block text-sm font-medium app-label mb-2">Botão 1 - Link de Destino</label>
                    <input type="text" name="hero_btn1_link" id="hero_btn1_link"
                           value="<?= Security::e($settings['hero_btn1_link'] ?? Url::to('/pagina') . '?slug=sobre-a-empresa') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="hero_btn2_text" class="block text-sm font-medium app-label mb-2">Botão 2 - Texto <span class="text-xs app-text-muted font-normal">(Deixe vazio para ocultar)</span></label>
                    <input type="text" name="hero_btn2_text" id="hero_btn2_text"
                           value="<?= Security::e($settings['hero_btn2_text'] ?? 'Nossos Serviços') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="hero_btn2_link" class="block text-sm font-medium app-label mb-2">Botão 2 - Link de Destino</label>
                    <input type="text" name="hero_btn2_link" id="hero_btn2_link"
                           value="<?= Security::e($settings['hero_btn2_link'] ?? '#servicos') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-4 app-border">
                <div>
                    <label for="articles_section_title" class="block text-sm font-medium app-label mb-2">Título da Seção de Matérias</label>
                    <input type="text" name="articles_section_title" id="articles_section_title"
                           value="<?= Security::e($settings['articles_section_title'] ?? 'Nossas Últimas Matérias') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="news_section_title" class="block text-sm font-medium app-label mb-2">Título da Seção de Novidades</label>
                    <input type="text" name="news_section_title" id="news_section_title"
                           value="<?= Security::e($settings['news_section_title'] ?? 'Últimas Novidades') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-4 app-border">
                <div>
                    <label for="youtube_section_title" class="block text-sm font-medium app-label mb-2">Subtítulo do Vídeo</label>
                    <input type="text" name="youtube_section_title" id="youtube_section_title"
                           value="<?= Security::e($settings['youtube_section_title'] ?? 'Acompanhe nosso Canal') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="youtube_section_subtitle" class="block text-sm font-medium app-label mb-2">Texto da Seção de Vídeo</label>
                    <textarea name="youtube_section_subtitle" id="youtube_section_subtitle" rows="2"
                              class="app-input block w-full sm:text-sm p-2.5"><?= Security::e($settings['youtube_section_subtitle'] ?? 'Fique por dentro das últimas tendências de tecnologia, tutoriais e novidades diretamente no nosso canal do YouTube.') ?></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-4 app-border">
                <div>
                    <label for="client_area_text" class="block text-sm font-medium app-label mb-2">Texto do Botão Área do Cliente <span class="text-xs app-text-muted font-normal">(Deixe vazio para ocultar)</span></label>
                    <input type="text" name="client_area_text" id="client_area_text"
                           value="<?= Security::e($settings['client_area_text'] ?? 'Área do Cliente') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="client_area_link" class="block text-sm font-medium app-label mb-2">Link da Área do Cliente</label>
                    <input type="url" name="client_area_link" id="client_area_link"
                           value="<?= Security::e($settings['client_area_link'] ?? 'https://devsolutio.com.br/cm/') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 border-t pt-4 app-border">
                <div>
                    <label for="footer_about_text" class="block text-sm font-medium app-label mb-2">Texto Descritivo do Rodapé</label>
                    <textarea name="footer_about_text" id="footer_about_text" rows="2"
                              class="app-input block w-full sm:text-sm p-2.5"><?= Security::e($settings['footer_about_text'] ?? 'Soluções em tecnologia da informação. Trazendo inovação e estabilidade para o seu negócio.') ?></textarea>
                </div>
            </div>
        </div>
    </section>

    <!-- Contatos -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 flex items-center gap-2">
            <i class="fa-solid fa-address-book text-blue-500 text-xl" aria-hidden="true"></i> Contatos do Rodapé
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="contact_email" class="block text-sm font-medium app-label mb-2">E-mail de Contato</label>
                <input type="email" name="contact_email" id="contact_email"
                       value="<?= Security::e($settings['contact_email'] ?? 'contato@devsolutio.com.br') ?>"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
            <div>
                <label for="contact_phone" class="block text-sm font-medium app-label mb-2">Telefone Principal</label>
                <input type="text" name="contact_phone" id="contact_phone"
                       value="<?= Security::e($settings['contact_phone'] ?? '(00) 0000-0000') ?>"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
        </div>
    </section>

    <!-- WhatsApp -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 flex items-center gap-2">
            <i class="fa-brands fa-whatsapp text-emerald-500 text-xl" aria-hidden="true"></i> Integração WhatsApp
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="whatsapp_number" class="block text-sm font-medium app-label mb-2">Número (Apenas números, com DDI + DDD)</label>
                <input type="text" name="whatsapp_number" id="whatsapp_number"
                       value="<?= Security::e($settings['whatsapp_number'] ?? '556799999999') ?>"
                       placeholder="Ex: 556799999999"
                       class="app-input block w-full sm:text-sm p-2.5">
                <p class="text-xs app-text-muted mt-1">Exemplo Brasil: 55 (DDI) 67 (DDD) 99999999 (Número)</p>
            </div>
            <div>
                <label for="whatsapp_message" class="block text-sm font-medium app-label mb-2">Mensagem Padrão</label>
                <input type="text" name="whatsapp_message" id="whatsapp_message"
                       value="<?= Security::e($settings['whatsapp_message'] ?? 'Olá! Gostaria de mais informações sobre os serviços.') ?>"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
        </div>
    </section>

    <!-- YouTube -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-4 flex items-center gap-2">
            <i class="fa-brands fa-youtube text-red-500 text-xl" aria-hidden="true"></i> Canal do YouTube (Página Inicial)
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="youtube_channel_id" class="block text-sm font-medium app-label mb-2">ID do Canal (Channel ID)</label>
                <input type="text" name="youtube_channel_id" id="youtube_channel_id"
                       value="<?= Security::e($settings['youtube_channel_id'] ?? '') ?>"
                       placeholder="Ex: UC_x5XG1OV2P6uZZ5FSM9Ttw"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
            <div>
                <label for="youtube_api_key" class="block text-sm font-medium app-label mb-2">API Key (Google Cloud Console)</label>
                <input type="password" name="youtube_api_key" id="youtube_api_key" autocomplete="off"
                       value="<?= Security::e($settings['youtube_api_key'] ?? '') ?>"
                       placeholder="Sua chave de API do YouTube Data v3"
                       class="app-input block w-full sm:text-sm p-2.5">
            </div>
        </div>
    </section>

    <!-- Redes Sociais -->
    <section class="app-card rounded-lg p-6">
        <h2 class="text-lg font-semibold app-text-primary mb-2 flex items-center gap-2">
            <i class="fa-solid fa-share-nodes text-indigo-500 text-xl" aria-hidden="true"></i> Postagem Automática (Facebook &amp; Instagram)
        </h2>
        <p class="text-sm app-text-muted mb-6">Preencha as chaves da API Graph do Facebook Developers para publicação automática de novas matérias.</p>

        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="facebook_page_id" class="block text-sm font-medium app-label mb-2">ID da Página do Facebook</label>
                    <input type="text" name="facebook_page_id" id="facebook_page_id"
                           value="<?= Security::e($settings['facebook_page_id'] ?? '') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="facebook_access_token" class="block text-sm font-medium app-label mb-2">Token de Acesso (Página)</label>
                    <input type="password" name="facebook_access_token" id="facebook_access_token" autocomplete="off"
                           value="<?= Security::e($settings['facebook_access_token'] ?? '') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-4 app-border">
                <div>
                    <label for="instagram_account_id" class="block text-sm font-medium app-label mb-2">ID da Conta Business do Instagram</label>
                    <input type="text" name="instagram_account_id" id="instagram_account_id"
                           value="<?= Security::e($settings['instagram_account_id'] ?? '') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
                <div>
                    <label for="instagram_access_token" class="block text-sm font-medium app-label mb-2">Token de Acesso (Instagram)</label>
                    <input type="password" name="instagram_access_token" id="instagram_access_token" autocomplete="off"
                           value="<?= Security::e($settings['instagram_access_token'] ?? '') ?>"
                           class="app-input block w-full sm:text-sm p-2.5">
                </div>
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="app-btn-primary px-6 py-2.5 rounded-md font-semibold shadow-sm">
            <i class="fa-solid fa-save mr-2" aria-hidden="true"></i> Salvar Configurações
        </button>
    </div>
</form>

<?php require __DIR__ . '/layout/footer.php'; ?>
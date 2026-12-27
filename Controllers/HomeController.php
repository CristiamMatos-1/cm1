<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Security;
use Core\Services\YouTubeService;
use Core\Url;
use Models\Article;
use Models\Page;
use Models\Setting;

class HomeController extends Controller
{
    /**
     * Endpoint leve de verificação de saúde para monitoramento e smoke tests.
     */
    public function health(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');

        $dbOk = true;
        try {
            \Config\Database::getInstance()->getConnection()->query('SELECT 1');
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        http_response_code($dbOk ? 200 : 503);
        echo json_encode([
            'status' => $dbOk ? 'ok' : 'degraded',
            'app' => 'cm1',
            'database' => $dbOk ? 'connected' : 'unavailable',
            'timestamp' => gmdate('c'),
        ], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Monta dados comuns de contato e WhatsApp para todas as páginas públicas.
     */
    private function getSharedPublicData(Setting $settingModel): array
    {
        $companyName = $settingModel->get('company_name', 'DevSolutio');
        $whatsappNumber = preg_replace('/\D+/', '', $settingModel->get('whatsapp_number', '556799999999')) ?: '556799999999';
        $whatsappMessage = $settingModel->get('whatsapp_message', 'Olá! Gostaria de mais informações sobre os serviços.');
        $contactEmail = $settingModel->get('contact_email', 'contato@devsolutio.com.br');
        $contactPhone = $settingModel->get('contact_phone', '(00) 0000-0000');

        return [
            'companyName' => $companyName,
            'whatsappUrl' => 'https://wa.me/' . $whatsappNumber . '?text=' . urlencode($whatsappMessage),
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
        ];
    }

    /**
     * Página inicial do site.
     */
    public function index(): void
    {
        $settingModel = new Setting();
        $shared = $this->getSharedPublicData($settingModel);

        $ytService = new YouTubeService();
        $latestVideoId = $ytService->getLatestVideoId();

        $articleModel = new Article();
        $latestArticles = $articleModel->getPublished(3);

        $heroTitle = $settingModel->get('hero_title', 'Inovação e Tecnologia para o seu Negócio');
        $heroSubtitle = $settingModel->get('hero_subtitle', 'Entregamos soluções de ponta, desenvolvimento de sistemas e infraestrutura moderna para impulsionar o seu sucesso no mundo digital.');

        $this->render('home/index', [
            'title' => $shared['companyName'] . ' - Soluções em Tecnologia',
            'metaDescription' => $heroSubtitle,
            'latestVideoId' => $latestVideoId,
            'whatsappUrl' => $shared['whatsappUrl'],
            'contactEmail' => $shared['contactEmail'],
            'contactPhone' => $shared['contactPhone'],
            'articles' => $latestArticles,
            'heroTitle' => $heroTitle,
            'heroSubtitle' => $heroSubtitle,
            'heroBtn1Text' => $settingModel->get('hero_btn1_text', 'Conheça a Empresa'),
            'heroBtn1Link' => $settingModel->get('hero_btn1_link', Url::to('/pagina') . '?slug=sobre-a-empresa'),
            'heroBtn2Text' => $settingModel->get('hero_btn2_text', 'Nossos Serviços'),
            'heroBtn2Link' => $settingModel->get('hero_btn2_link', '#servicos'),
            'articlesSectionTitle' => $settingModel->get('articles_section_title', 'Nossas Últimas Matérias'),
            'newsSectionTitle' => $settingModel->get('news_section_title', 'Últimas Novidades'),
            'youtubeSectionTitle' => $settingModel->get('youtube_section_title', 'Acompanhe nosso Canal'),
            'youtubeSectionSubtitle' => $settingModel->get('youtube_section_subtitle', 'Fique por dentro das últimas tendências de tecnologia, tutoriais e novidades diretamente no nosso canal do YouTube.'),
            'youtubeChannelId' => $settingModel->get('youtube_channel_id', ''),
        ]);
    }

    /**
     * Página dinâmica genérica.
     */
    public function page(): void
    {
        $slug = Security::sanitizeText($_GET['slug'] ?? '', 180);
        if ($slug === '') {
            $this->redirect('/');
        }

        $pageModel = new Page();
        $page = $pageModel->findBySlug($slug);

        if (!$page) {
            http_response_code(404);
            $this->render('errors/404');
            return;
        }

        $settingModel = new Setting();
        $shared = $this->getSharedPublicData($settingModel);

        $this->render('home/page', [
            'title' => $page['title'] . ' - ' . $shared['companyName'],
            'metaDescription' => mb_substr(trim(strip_tags((string) $page['content'])), 0, 160, 'UTF-8'),
            'pageTitle' => $page['title'],
            'content' => $page['content'],
            'whatsappUrl' => $shared['whatsappUrl'],
            'contactEmail' => $shared['contactEmail'],
            'contactPhone' => $shared['contactPhone'],
        ]);
    }

    /**
     * Página de listagem de matérias.
     */
    public function materias(): void
    {
        $settingModel = new Setting();
        $shared = $this->getSharedPublicData($settingModel);

        $articleModel = new Article();
        $articles = $articleModel->getPublished(100);

        $this->render('home/materias', [
            'title' => 'Matérias - ' . $shared['companyName'],
            'metaDescription' => 'Confira todas as matérias, artigos técnicos e novidades publicados pela ' . $shared['companyName'] . '.',
            'articles' => $articles,
            'whatsappUrl' => $shared['whatsappUrl'],
            'contactEmail' => $shared['contactEmail'],
            'contactPhone' => $shared['contactPhone'],
        ]);
    }

    /**
     * Exibe a leitura completa de um artigo.
     */
    public function artigo(): void
    {
        $slug = Security::sanitizeText($_GET['slug'] ?? '', 200);
        if ($slug === '') {
            $this->redirect('/materias');
        }

        $articleModel = new Article();
        $article = $articleModel->findBySlug($slug);

        if (!$article) {
            http_response_code(404);
            $this->render('errors/404');
            return;
        }

        $settingModel = new Setting();
        $shared = $this->getSharedPublicData($settingModel);

        $this->render('home/article', [
            'title' => $article['title'] . ' - ' . $shared['companyName'],
            'metaDescription' => mb_substr(trim(strip_tags((string) $article['content'])), 0, 160, 'UTF-8'),
            'ogType' => 'article',
            'article' => $article,
            'whatsappUrl' => $shared['whatsappUrl'],
            'contactEmail' => $shared['contactEmail'],
            'contactPhone' => $shared['contactPhone'],
        ]);
    }
}

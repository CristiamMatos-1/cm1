<?php

declare(strict_types=1);

namespace Controllers;

use Config\App;
use Config\Database;
use Core\Controller;
use Core\HtmlContent;
use Core\Seo;
use Core\Services\HomeVideoService;
use Core\Services\SiteContextService;
use Models\Article;
use Models\Banner;
use Models\Page;
use Models\Setting;
use Throwable;

class HomeController extends Controller
{
    private SiteContextService $siteContext;

    public function __construct()
    {
        $this->siteContext = new SiteContextService();
    }

    public function index(): void
    {
        $settings = new Setting();
        $articles = [];
        try {
            $articles = (new Article())->getPublished(3);
        } catch (Throwable $e) {
            $articles = [];
        }

        $homeVideo = (new HomeVideoService($settings))->forHomepage();
        $banners = [];
        try {
            $banners = (new Banner())->getActive();
        } catch (Throwable $e) {
            $banners = [];
        }

        $newsPages = [];
        try {
            $newsPages = (new Page())->getPublishedFor(Page::PLACE_NEWS);
        } catch (Throwable $e) {
            $newsPages = [];
        }

        $company = $settings->get('company_name', 'Cristiam Matos');
        $heroSubtitle = $settings->get('hero_subtitle', '');
        $homeTitle = $company;

        $this->render('home/index', array_merge($this->siteContext->layoutData(), [
            'title' => $homeTitle,
            'seo' => [
                'title' => $homeTitle,
                'description' => $heroSubtitle,
                'keywords' => '',
            ],
            'canonicalUrl' => App::absoluteUrl(''),
            'banners' => $banners,
            'articles' => $articles,
            'newsPages' => $newsPages,
            'heroTitle' => $settings->get('hero_title', ''),
            'heroSubtitle' => $heroSubtitle,
            'heroBtn1Text' => $settings->get('hero_btn1_text', ''),
            'heroBtn1Link' => $settings->get('hero_btn1_link', url('pagina', ['slug' => 'sobre-a-empresa'])),
            'heroBtn2Text' => $settings->get('hero_btn2_text', ''),
            'heroBtn2Link' => $settings->get('hero_btn2_link', '#servicos'),
            'articlesSectionTitle' => $settings->get('articles_section_title', 'Nossas Últimas Matérias'),
            'newsSectionTitle' => $settings->get('news_section_title', ''),
            'homeVideo' => $homeVideo,
        ]));
    }

    public function page(): void
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        if ($slug === '') {
            $this->renderNotFound('/pagina');
            return;
        }

        $page = (new Page())->findBySlug($slug);
        if (!$page) {
            $this->renderNotFound('/pagina?slug=' . $slug);
            return;
        }

        $company = (new Setting())->get('company_name', 'Cristiam Matos');
        $fallbackTitle = $page['title'] . ' - ' . $company;
        $fallbackDesc = HtmlContent::excerpt((string) ($page['content'] ?? ''), 160);

        $this->render('home/page', array_merge($this->siteContext->layoutData(), [
            'title' => $fallbackTitle,
            'pageTitle' => $page['title'],
            'content' => $page['content'],
            'seo' => Seo::resolve($page, $fallbackTitle, $fallbackDesc),
            'canonicalUrl' => App::absoluteUrl('pagina', ['slug' => $page['slug']]),
        ]));
    }

    public function materias(): void
    {
        $articles = [];
        try {
            $articles = (new Article())->getPublished(100);
        } catch (Throwable $e) {
            $articles = [];
        }

        $company = (new Setting())->get('company_name', 'Cristiam Matos');
        $pageTitle = 'Matérias - ' . $company;

        $this->render('home/materias', array_merge($this->siteContext->layoutData(), [
            'title' => $pageTitle,
            'seo' => [
                'title' => $pageTitle,
                'description' => 'Acompanhe artigos, reflexões e novidades de ' . $company . '.',
                'keywords' => 'matérias, artigos, novidades',
            ],
            'canonicalUrl' => App::absoluteUrl('materias'),
            'articles' => $articles,
        ]));
    }

    public function artigo(): void
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        if ($slug === '') {
            $this->renderNotFound('/artigo');
            return;
        }

        $article = (new Article())->findBySlug($slug);
        if (!$article) {
            $this->renderNotFound('/artigo?slug=' . $slug);
            return;
        }

        $company = (new Setting())->get('company_name', 'Cristiam Matos');
        $fallbackTitle = $article['title'] . ' - ' . $company;
        $fallbackDesc = HtmlContent::excerpt((string) ($article['content'] ?? ''), 160);

        $this->render('home/article', array_merge($this->siteContext->layoutData(), [
            'title' => $fallbackTitle,
            'article' => $article,
            'seo' => Seo::resolve($article, $fallbackTitle, $fallbackDesc),
            'canonicalUrl' => App::absoluteUrl('artigo', ['slug' => $article['slug']]),
        ]));
    }

    /**
     * Endpoint de verificação de saúde operacional (RF-08 / ISO/IEC 25010 Confiabilidade).
     */
    public function health(): void
    {
        $dbStatus = 'disconnected';
        $driver = 'unknown';
        $healthy = false;

        try {
            $db = Database::getInstance();
            $driver = $db->getDriver();
            if ($db->isConnected()) {
                $db->getConnection()->query('SELECT 1')->fetchColumn();
                $dbStatus = 'connected';
                $healthy = true;
            }
        } catch (Throwable $e) {
            error_log('Healthcheck DB falhou: ' . $e->getMessage());
        }

        http_response_code($healthy ? 200 : 503);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        echo json_encode([
            'status' => $healthy ? 'ok' : 'degraded',
            'database' => $dbStatus,
            'driver' => $driver,
            'timestamp' => gmdate('c'),
        ], JSON_UNESCAPED_UNICODE);
    }

    private function renderNotFound(string $requestedPath): void
    {
        http_response_code(404);
        $requested = htmlspecialchars($requestedPath, ENT_QUOTES, 'UTF-8');
        $viewFile = dirname(__DIR__) . '/Views/errors/404.php';
        if (is_file($viewFile)) {
            require $viewFile;
            return;
        }
        echo '404 - Página não encontrada.';
    }
}

<?php

declare(strict_types=1);

namespace Controllers;

use Config\Env;
use Core\Controller;
use Core\Security;
use Core\Services\GeminiAIService;
use Core\Services\ImageUploadService;
use Core\Services\SocialMediaService;
use Core\Url;
use Models\Article;

class ArticleController extends Controller
{
    private Article $articleModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->articleModel = new Article();
    }

    /**
     * Lista todos os artigos no admin.
     */
    public function index(): void
    {
        $articles = $this->articleModel->getAll();

        $msg = $_SESSION['success_msg'] ?? null;
        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['success_msg'], $_SESSION['error_msg']);

        $this->render('admin/articles/index', [
            'title' => 'Gerenciar Artigos',
            'articles' => $articles,
            'msg' => $msg,
            'error' => $error,
        ]);
    }

    /**
     * Mostra o formulário de criação.
     */
    public function create(): void
    {
        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['error_msg']);

        $this->render('admin/articles/create', [
            'title' => 'Novo Artigo',
            'error' => $error,
        ]);
    }

    /**
     * Processa a criação (POST).
     */
    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/articles');
        }

        $this->verifyCsrfOrRedirect('/admin/articles/create', 'error_msg');

        $title = Security::sanitizeText($_POST['title'] ?? '', 255);
        $content = Security::sanitizeHtml((string) ($_POST['content'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;

        if ($title === '' || $content === '') {
            $_SESSION['error_msg'] = 'Título e conteúdo são obrigatórios.';
            $this->redirect('/admin/articles/create');
        }

        $slug = $this->articleModel->generateSlug($title);
        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'is_published' => $isPublished,
            'author_id' => (int) $_SESSION['user_id'],
        ];

        $uploadResult = $this->handleFeaturedImageUpload('/admin/articles/create');
        if ($uploadResult !== null) {
            $data['featured_image'] = $uploadResult;
        }

        $articleId = $this->articleModel->create($data);

        if ($articleId > 0) {
            if (isset($_POST['post_social']) && $isPublished === 1) {
                $socialService = new SocialMediaService();
                $baseUrl = rtrim(Env::get('APP_URL', 'https://devsolutio.com.br/cm1') ?? '', '/');
                $articleUrl = $baseUrl . '/artigo?slug=' . urlencode($slug);
                $socialService->postToMeta($title, $articleUrl, $data['featured_image'] ?? null);
            }

            $_SESSION['success_msg'] = 'Artigo criado com sucesso!';
            $this->redirect('/admin/articles');
        }

        $_SESSION['error_msg'] = 'Erro ao salvar no banco de dados.';
        $this->redirect('/admin/articles/create');
    }

    /**
     * Exibe o formulário de edição de um artigo.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $this->redirect('/admin/articles');
        }

        $article = $this->articleModel->findById((int) $id);
        if (!$article) {
            $this->redirect('/admin/articles');
        }

        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['error_msg']);

        $this->render('admin/articles/edit', [
            'title' => 'Editar Artigo',
            'article' => $article,
            'error' => $error,
        ]);
    }

    /**
     * Atualiza o artigo no banco.
     */
    public function update(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/articles');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $redirectBack = $id ? "/admin/articles/edit?id={$id}" : '/admin/articles';
        $this->verifyCsrfOrRedirect($redirectBack, 'error_msg');

        $title = Security::sanitizeText($_POST['title'] ?? '', 255);
        $content = Security::sanitizeHtml((string) ($_POST['content'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;

        if (!$id || $title === '' || $content === '') {
            $_SESSION['error_msg'] = 'Campos obrigatórios não preenchidos.';
            $this->redirect($redirectBack);
        }

        $data = [
            'title' => $title,
            'content' => $content,
            'is_published' => $isPublished,
        ];

        $uploadResult = $this->handleFeaturedImageUpload($redirectBack);
        if ($uploadResult !== null) {
            $data['featured_image'] = $uploadResult;
        }

        if ($this->articleModel->update((int) $id, $data)) {
            $_SESSION['success_msg'] = 'Artigo atualizado com sucesso!';
            $this->redirect('/admin/articles');
        }

        $_SESSION['error_msg'] = 'Erro ao atualizar no banco de dados.';
        $this->redirect($redirectBack);
    }

    /**
     * Endpoint API (AJAX) para gerar conteúdo com Gemini IA.
     */
    public function generateAiContent(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método não permitido']);
            exit;
        }

        $input = json_decode((string) file_get_contents('php://input'), true);
        $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        $csrfToken = is_string($csrfHeader) ? $csrfHeader : ($input['csrf_token'] ?? null);

        if (!Security::verifyCsrf(is_string($csrfToken) ? $csrfToken : null)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Token CSRF inválido ou sessão expirada']);
            exit;
        }

        $topic = Security::sanitizeText($input['topic'] ?? '', 250);
        if ($topic === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Tema não fornecido']);
            exit;
        }

        $gemini = new GeminiAIService();
        $content = $gemini->generateArticleContent($topic);

        if ($content !== null) {
            echo json_encode(['success' => true, 'content' => $content]);
        } else {
            http_response_code(502);
            echo json_encode(['success' => false, 'message' => 'Falha ao conectar com a IA']);
        }
        exit;
    }

    /**
     * Exclui um artigo (protegido por autenticação e CSRF).
     */
    public function delete(): void
    {
        $this->verifyCsrfOrRedirect('/admin/articles', 'error_msg');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->articleModel->delete((int) $id);
            $_SESSION['success_msg'] = 'Artigo removido com sucesso!';
        }

        $this->redirect('/admin/articles');
    }

    /**
     * Processa upload de imagem de destaque com mensagens amigáveis.
     */
    private function handleFeaturedImageUpload(string $redirectOnError): ?string
    {
        if (!isset($_FILES['featured_image']) || $_FILES['featured_image']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $errCode = (int) $_FILES['featured_image']['error'];
        if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
            $_SESSION['error_msg'] = 'A imagem excede o limite de upload do servidor.';
            $this->redirect($redirectOnError);
        }

        if ($errCode !== UPLOAD_ERR_OK) {
            $_SESSION['error_msg'] = 'Erro ao fazer upload da imagem. Código: ' . $errCode;
            $this->redirect($redirectOnError);
        }

        $uploadService = new ImageUploadService();
        $imagePath = $uploadService->upload($_FILES['featured_image']);

        if ($imagePath === false) {
            if (empty($_SESSION['error_msg'])) {
                $_SESSION['error_msg'] = 'Erro ao processar a imagem de destaque.';
            }
            $this->redirect($redirectOnError);
        }

        return (string) $imagePath;
    }
}

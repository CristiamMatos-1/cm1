<?php

declare(strict_types=1);

namespace Controllers;

use Config\Database;
use Core\Controller;
use Core\Security;
use Models\Page;

class AdminPageController extends Controller
{
    private Page $pageModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->checkAndCreatePagesTable();
        $this->pageModel = new Page();
    }

    /**
     * Garante a existência da tabela `pages` com seed inicial seguro.
     */
    private function checkAndCreatePagesTable(): void
    {
        try {
            $db = Database::getInstance()->getConnection();
            $db->exec(
                'CREATE TABLE IF NOT EXISTS `pages` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `title` VARCHAR(255) NOT NULL,
                    `slug` VARCHAR(255) NOT NULL UNIQUE,
                    `content` TEXT NOT NULL,
                    `is_published` BOOLEAN DEFAULT TRUE,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            );

            $count = (int) $db->query('SELECT COUNT(*) FROM pages')->fetchColumn();
            if ($count === 0) {
                $defaultPages = [
                    ['title' => 'Sobre a Empresa', 'slug' => 'sobre-a-empresa', 'content' => '<p>Conteúdo da página Sobre a Empresa.</p>'],
                    ['title' => 'Tecnologias', 'slug' => 'tecnologias', 'content' => '<p>Conteúdo da página Tecnologias.</p>'],
                    ['title' => 'Parceiros', 'slug' => 'parceiros', 'content' => '<p>Conteúdo da página Parceiros.</p>'],
                    ['title' => 'Contato', 'slug' => 'contato', 'content' => '<p>Conteúdo da página Contato.</p>'],
                ];
                $stmt = $db->prepare('INSERT INTO pages (title, slug, content, is_published) VALUES (:title, :slug, :content, 1)');
                foreach ($defaultPages as $page) {
                    $stmt->execute($page);
                }
            }
        } catch (\Throwable $e) {
            error_log('AdminPageController::checkAndCreatePagesTable erro: ' . $e->getMessage());
        }
    }

    public function index(): void
    {
        $msg = $_SESSION['page_msg'] ?? null;
        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['page_msg'], $_SESSION['error_msg']);

        $pages = $this->pageModel->getAll();

        $this->render('admin/pages/index', [
            'title' => 'Gerenciar Páginas - Admin',
            'pages' => $pages,
            'msg' => $msg,
            'error' => $error,
        ]);
    }

    public function create(): void
    {
        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['error_msg']);

        $this->render('admin/pages/create', [
            'title' => 'Nova Página - Admin',
            'error' => $error,
        ]);
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $this->redirect('/admin/pages');
        }

        $page = $this->pageModel->findById((int) $id);
        if (!$page) {
            $this->redirect('/admin/pages');
        }

        $error = $_SESSION['error_msg'] ?? null;
        unset($_SESSION['error_msg']);

        $this->render('admin/pages/edit', [
            'title' => 'Editar Página - Admin',
            'page' => $page,
            'error' => $error,
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/pages');
        }

        $this->verifyCsrfOrRedirect('/admin/pages/create', 'error_msg');

        $title = Security::sanitizeText($_POST['title'] ?? '', 255);
        $content = Security::sanitizeHtml((string) ($_POST['content'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;

        if ($title === '' || $content === '') {
            $_SESSION['error_msg'] = 'Título e conteúdo são obrigatórios.';
            $this->redirect('/admin/pages/create');
        }

        $this->pageModel->create([
            'title' => $title,
            'content' => $content,
            'is_published' => $isPublished,
        ]);

        $_SESSION['page_msg'] = 'Página criada com sucesso!';
        $this->redirect('/admin/pages');
    }

    public function update(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/pages');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $redirectBack = $id ? "/admin/pages/edit?id={$id}" : '/admin/pages';
        $this->verifyCsrfOrRedirect($redirectBack, 'error_msg');

        $title = Security::sanitizeText($_POST['title'] ?? '', 255);
        $content = Security::sanitizeHtml((string) ($_POST['content'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;

        if (!$id || $title === '' || $content === '') {
            $_SESSION['error_msg'] = 'Título e conteúdo são obrigatórios.';
            $this->redirect($redirectBack);
        }

        $this->pageModel->update((int) $id, [
            'title' => $title,
            'content' => $content,
            'is_published' => $isPublished,
        ]);

        $_SESSION['page_msg'] = 'Página atualizada com sucesso!';
        $this->redirect('/admin/pages');
    }

    public function delete(): void
    {
        $this->verifyCsrfOrRedirect('/admin/pages', 'error_msg');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->pageModel->delete((int) $id);
            $_SESSION['page_msg'] = 'Página removida com sucesso!';
        }

        $this->redirect('/admin/pages');
    }
}
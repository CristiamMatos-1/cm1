<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Article;
use Models\Page;
use Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireAuth();
    }

    /**
     * Dashboard Principal do Admin com métricas reais do banco de dados.
     */
    public function index(): void
    {
        $stats = [
            'articles' => (new Article())->countAll(),
            'pages' => (new Page())->countAll(),
            'users' => (new User())->countAll(),
        ];

        $this->render('admin/dashboard', [
            'title' => 'Dashboard - Admin',
            'user_name' => $_SESSION['user_name'] ?? 'Administrador',
            'stats' => $stats,
        ]);
    }
}

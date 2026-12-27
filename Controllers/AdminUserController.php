<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Security;
use Models\User;

class AdminUserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->userModel = new User();
    }

    public function index(): void
    {
        $users = $this->userModel->getAll();

        $msg = $_SESSION['user_msg'] ?? null;
        $error = $_SESSION['user_error'] ?? null;
        unset($_SESSION['user_msg'], $_SESSION['user_error']);

        $this->render('admin/users/index', [
            'title' => 'Gerenciar Usuários - Admin',
            'users' => $users,
            'msg' => $msg,
            'error' => $error,
        ]);
    }

    public function create(): void
    {
        $error = $_SESSION['user_error'] ?? null;
        unset($_SESSION['user_error']);

        $this->render('admin/users/create', [
            'title' => 'Novo Usuário - Admin',
            'error' => $error,
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/users');
        }

        $this->verifyCsrfOrRedirect('/admin/users/create', 'user_error');

        $name = Security::sanitizeText($_POST['name'] ?? '', 120);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !$email || mb_strlen($password, 'UTF-8') < 6) {
            $_SESSION['user_error'] = 'Preencha nome, e-mail válido e senha com pelo menos 6 caracteres.';
            $this->redirect('/admin/users/create');
        }

        $success = $this->userModel->create([
            'name' => $name,
            'email' => (string) $email,
            'password' => $password,
        ]);

        if ($success) {
            $_SESSION['user_msg'] = 'Usuário criado com sucesso!';
            $this->redirect('/admin/users');
        }

        $_SESSION['user_error'] = 'Erro: Este e-mail já está em uso por outro usuário.';
        $this->redirect('/admin/users/create');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $user = $id ? $this->userModel->findById((int) $id) : null;

        if (!$user) {
            $_SESSION['user_error'] = 'Usuário não encontrado.';
            $this->redirect('/admin/users');
        }

        $error = $_SESSION['user_error'] ?? null;
        unset($_SESSION['user_error']);

        $this->render('admin/users/edit', [
            'title' => 'Editar Usuário - Admin',
            'user' => $user,
            'error' => $error,
        ]);
    }

    public function update(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/users');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $redirectBack = $id ? "/admin/users/edit?id={$id}" : '/admin/users';
        $this->verifyCsrfOrRedirect($redirectBack, 'user_error');

        $name = Security::sanitizeText($_POST['name'] ?? '', 120);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if (!$id || $name === '' || !$email) {
            $_SESSION['user_error'] = 'Nome e e-mail válido são obrigatórios.';
            $this->redirect($redirectBack);
        }

        if ($password !== '' && mb_strlen($password, 'UTF-8') < 6) {
            $_SESSION['user_error'] = 'A nova senha deve ter pelo menos 6 caracteres.';
            $this->redirect($redirectBack);
        }

        $existing = $this->userModel->findByEmail((string) $email);
        if ($existing && (int) $existing['id'] !== (int) $id) {
            $_SESSION['user_error'] = 'Este e-mail já está em uso por outro usuário.';
            $this->redirect($redirectBack);
        }

        $success = $this->userModel->update((int) $id, [
            'name' => $name,
            'email' => (string) $email,
            'password' => $password,
        ]);

        if ($success) {
            $_SESSION['user_msg'] = 'Usuário atualizado com sucesso!';
        } else {
            $_SESSION['user_error'] = 'Falha ao atualizar o usuário.';
        }

        $this->redirect('/admin/users');
    }

    public function delete(): void
    {
        $this->verifyCsrfOrRedirect('/admin/users', 'user_error');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect('/admin/users');
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            $_SESSION['user_error'] = 'Você não pode excluir a si mesmo enquanto estiver logado.';
        } else {
            $success = $this->userModel->delete((int) $id);
            if ($success) {
                $_SESSION['user_msg'] = 'Usuário excluído com sucesso!';
            } else {
                $_SESSION['user_error'] = 'Não é possível excluir o único usuário do sistema.';
            }
        }

        $this->redirect('/admin/users');
    }
}

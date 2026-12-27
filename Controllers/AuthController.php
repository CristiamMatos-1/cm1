<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Security;
use Models\User;

class AuthController extends Controller
{
    /**
     * Exibe a tela de login.
     */
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/admin');
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        $this->render('auth/login', [
            'title' => 'Login Administrativo',
            'error' => $error,
        ]);
    }

    /**
     * Processa a tentativa de login (POST).
     */
    public function authenticate(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/login');
        }

        $this->verifyCsrfOrRedirect('/login', 'login_error');

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if (!$email || $password === '') {
            $_SESSION['login_error'] = 'Informe um e-mail válido e sua senha.';
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->authenticate((string) $email, $password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = (string) $user['name'];
            $_SESSION['user_email'] = (string) $user['email'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $this->redirect('/admin');
        }

        $_SESSION['login_error'] = 'E-mail ou senha incorretos.';
        $this->redirect('/login');
    }

    /**
     * Encerra a sessão de forma segura (invalida cookie).
     */
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        session_destroy();
        $this->redirect('/login');
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Security\Csrf;
use App\Security\Session;
use App\Services\AuthService;
use RuntimeException;

class AuthController extends Controller
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService(new UserRepository());
    }

    public function login(): void
    {
        Session::start();

        if (Session::user() !== null) {
            $this->redirect('index.php');
        }

        $error = null;
        $email = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::check();

            $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

            try {
                $user = $this->auth->authenticate($email, $password);
            } catch (RuntimeException $exception) {
                error_log($exception->getMessage());
                $user  = null;
                $error = 'Service momentanément indisponible.';
            }

            if ($user !== null) {
                $this->auth->login($user);
                Session::flash('Bienvenue ' . $user['firstname'] . ' !');
                $this->redirect('index.php');
            }

            // Message volontairement identique pour un e-mail inconnu ou un mauvais mot de passe.
            $error ??= 'E-mail ou mot de passe incorrect.';
        }

        $this->render('auth/login', ['error' => $error, 'email' => $email]);
    }

    public function logout(): void
    {
        Session::start();
        $this->requirePost();
        Csrf::check();

        $this->auth->logout();
        $this->redirect('login.php');
    }
}

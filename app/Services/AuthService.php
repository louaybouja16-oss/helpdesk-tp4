<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {
    }

    /**
     * Retourne l'utilisateur si l'e-mail et le mot de passe sont corrects, sinon null.
     */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail(trim($email));

        if ($user === null) {
            return null;
        }

        // Jamais de comparaison directe avec le hash : password_verify().
        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return $user;
    }

    /**
     * Ouvre la session après une connexion réussie.
     */
    public function login(array $user): void
    {
        session_regenerate_id(true);

        // Uniquement les informations utiles (jamais le hash du mot de passe).
        $_SESSION['user'] = [
            'id'        => (int) $user['id'],
            'firstname' => $user['firstname'],
            'lastname'  => $user['lastname'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
    }
}

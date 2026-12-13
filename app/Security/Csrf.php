<?php

declare(strict_types=1);

namespace App\Security;

/**
 * Protection CSRF : un jeton aléatoire stocké en session et renvoyé par chaque formulaire.
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');

        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function isValid(mixed $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Stoppe la requête (403) si le jeton est absent ou incorrect.
     */
    public static function check(): void
    {
        if (!self::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Security;

/**
 * Démarrage de session avec des cookies correctement configurés,
 * et protection des pages privées.
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $https,   // Secure uniquement en HTTPS
            'httponly' => true,     // inaccessible au JavaScript
            'samesite' => 'Lax',
        ]);

        session_start();
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * À appeler en haut de chaque page privée.
     */
    public static function requireLogin(): array
    {
        self::start();

        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }

        return $_SESSION['user'];
    }

    public static function flash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    public static function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $flash;
    }
}

<?php

declare(strict_types=1);

/**
 * Point d'entrée commun : autoloader PSR-4 (App\ => app/) + configuration.
 * Pas besoin de Composer : chaque page fait simplement require 'bootstrap.php'.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/app/' . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/config/database.php';

/*
 * Les erreurs techniques ne sont jamais affichées à l'utilisateur :
 * elles vont dans le journal du serveur (error_log) et une page générique est présentée.
 */
ini_set('display_errors', '0');
ini_set('log_errors', '1');

set_exception_handler(function (Throwable $exception): void {
    error_log(sprintf(
        '[Helpdesk] %s: %s (%s:%d)',
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Erreur : {$exception->getMessage()}\n");
        exit(1);
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    require __DIR__ . '/templates/fatal.php';
});

/**
 * Échappement HTML (protection XSS) à utiliser pour TOUTE donnée affichée.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

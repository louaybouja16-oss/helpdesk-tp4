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

/**
 * Échappement HTML (protection XSS) à utiliser pour TOUTE donnée affichée.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

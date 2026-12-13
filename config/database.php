<?php

declare(strict_types=1);

/**
 * Charge le fichier .env (s'il existe) dans les variables d'environnement.
 * Les valeurs déjà définies dans l'environnement système sont prioritaires.
 */
$envFile = dirname(__DIR__) . '/.env';

if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));

        if (getenv($key) === false) {
            putenv("$key=$value");
        }
    }
}

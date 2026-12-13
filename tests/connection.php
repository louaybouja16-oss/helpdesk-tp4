<?php

declare(strict_types=1);

/**
 * UC-04.2 – Test de connexion PDO.   php tests/connection.php
 */

require __DIR__ . '/helpers.php';

use App\Database\Database;

echo "UC-04.2 – Connexion PDO\n";

$pdo = Database::getConnection();
check('Connexion MySQL réussie', $pdo instanceof PDO);
check('La même connexion est réutilisée', Database::getConnection() === $pdo);
check('Le mode exception est activé', $pdo->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION);

$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
check('La table users existe', in_array('users', $tables, true));
check('La table tickets existe', in_array('tickets', $tables, true));

// Mauvais paramètres : message générique, sans identifiants
$reflection = new ReflectionProperty(Database::class, 'connection');
$reflection->setValue(null, null);
putenv('DB_NAME=base_qui_nexiste_pas');

try {
    Database::getConnection();
    check('Base incorrecte refusée', false);
} catch (RuntimeException $exception) {
    check('Base incorrecte : message générique', $exception->getMessage() === 'Connexion à la base impossible.');
    check('Le message ne contient pas les identifiants', !str_contains($exception->getMessage(), (string) getenv('DB_USER')) || getenv('DB_USER') === '');
}

summary();

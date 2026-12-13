<?php

declare(strict_types=1);

/**
 * Jeu de données de test.
 * Lancement : php database/seed.php  (après avoir exécuté database/schema.sql)
 *
 * Mot de passe des 3 comptes : MotDePasseTest123!
 */

require dirname(__DIR__) . '/bootstrap.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

$pdo     = Database::getConnection();
$users   = new UserRepository($pdo);
$tickets = new TicketRepository($pdo);

$password = 'MotDePasseTest123!';

$accounts = [
    ['Alice', 'Martin', 'user@helpdesk.test', 'user'],
    ['Thomas', 'Bernard', 'tech@helpdesk.test', 'technician'],
    ['Sarah', 'Admin', 'admin@helpdesk.test', 'admin'],
];

$ids = [];

foreach ($accounts as [$firstname, $lastname, $email, $role]) {
    $existing = $users->findByEmail($email);

    if ($existing !== null) {
        $ids[$role] = (int) $existing['id'];
        echo "Utilisateur déjà présent : $email\n";
        continue;
    }

    // Le mot de passe est haché AVANT d'être enregistré.
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $ids[$role] = $users->create(new User($firstname, $lastname, $email, $hash, $role));
    echo "Utilisateur créé : $email ($role)\n";
}

if ($tickets->findByUserId($ids['user']) === []) {
    $tickets->create(new Ticket(
        'Imprimante du 2e étage en panne',
        "L'imprimante affiche une erreur de bourrage papier depuis ce matin.",
        'high',
        'open',
        $ids['user']
    ));

    $tickets->create(new Ticket(
        'Accès VPN impossible',
        'Le client VPN refuse la connexion depuis la mise à jour de Windows.',
        'urgent',
        'open',
        $ids['user']
    ));

    echo "2 tickets de démonstration créés.\n";
}

echo "\nComptes de test (mot de passe : $password)\n";
foreach ($accounts as [, , $email, $role]) {
    echo " - $email ($role)\n";
}

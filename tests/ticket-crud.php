<?php

declare(strict_types=1);

/**
 * UC-04.1 / UC-04.3 / UC-04.4 – Scénario CRUD complet.   php tests/ticket-crud.php
 */

require __DIR__ . '/helpers.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$pdo        = Database::getConnection();
$repository = new TicketRepository($pdo);
$service    = new TicketService($repository, new UserRepository($pdo));

echo "UC-04.1 – Contraintes de la base\n";

$user = testUser('crud@helpdesk.test');

expectException('Ticket avec un utilisateur inexistant bloqué par la clé étrangère', PDOException::class,
    fn () => $repository->create(new Ticket('Test FK', 'Description de test FK', 'normal', 'open', 999999)));

expectException('Deux utilisateurs avec le même e-mail refusés (UNIQUE)', PDOException::class,
    fn () => (new UserRepository($pdo))->create(new App\Entities\User('X', 'Y', 'crud@helpdesk.test', 'hash', 'user')));

echo "\nUC-04.3 – CRUD du repository\n";

// Create
$ticket = new Ticket('Ecran noir', 'Le poste ne démarre plus après la coupure.', 'normal', 'open', (int) $user['id']);
$id     = $repository->create($ticket);
check("Create : ticket #$id créé", $id > 0);

// Read
$row = $repository->findById($id);
check('Read : ticket retrouvé par son id', $row !== null && $row['title'] === 'Ecran noir');
check('Read : ticket présent dans findByUserId', in_array($id, array_map('intval', array_column($repository->findByUserId((int) $user['id']), 'id')), true));
check('Read : ticket présent dans findAll', in_array($id, array_map('intval', array_column($repository->findAll(), 'id')), true));

// Update
$ticket->setTitle('Ecran noir (modifié)');
$ticket->setPriority('urgent');
check('Update : modification effectuée', $repository->update($ticket));
$row = $repository->findById($id);
check('Update : titre et priorité enregistrés', $row['title'] === 'Ecran noir (modifié)' && $row['priority'] === 'urgent');

// Delete
check('Delete : suppression effectuée', $repository->delete($id));
check('Delete : le ticket n\'existe plus', $repository->findById($id) === null);
check('Recherche d\'un identifiant inexistant -> null', $repository->findById(999999) === null);

echo "\nUC-04.4 – Validations du service\n";

$newId = $service->createTicket(new Ticket('Souris HS', 'La souris ne répond plus du tout.', 'low', 'closed', (int) $user['id']));
$row   = $repository->findById($newId);
check('Création avec un titre valide', $row !== null);
check('Un nouveau ticket reçoit le statut open', $row['status'] === 'open');

expectException('Titre vide refusé', InvalidArgumentException::class,
    fn () => $service->createTicket(new Ticket('   ', 'Une description suffisante', 'normal', 'open', (int) $user['id'])));
expectException('Description trop courte refusée', InvalidArgumentException::class,
    fn () => $service->createTicket(new Ticket('Titre', 'court', 'normal', 'open', (int) $user['id'])));
expectException('Priorité inconnue refusée', InvalidArgumentException::class,
    fn () => $service->createTicket(new Ticket('Titre', 'Une description suffisante', 'critique', 'open', (int) $user['id'])));
expectException('Auteur inexistant refusé', InvalidArgumentException::class,
    fn () => $service->createTicket(new Ticket('Titre', 'Une description suffisante', 'normal', 'open', 999999)));

try {
    $service->createTicket(new Ticket('', 'court', 'critique', 'open', (int) $user['id']));
    check('Plusieurs erreurs remontées ensemble', false);
} catch (App\Services\ValidationException $exception) {
    check('Plusieurs erreurs remontées ensemble (titre, description, priorité)',
        array_keys($exception->getErrors()) === ['title', 'description', 'priority']);
}

$repository->delete($newId);

summary();

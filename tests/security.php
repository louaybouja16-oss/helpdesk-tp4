<?php

declare(strict_types=1);

/**
 * UC-04.6 – Sécurité.   php tests/security.php
 */

require __DIR__ . '/helpers.php';

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Csrf;
use App\Security\ForbiddenException;
use App\Services\TicketService;

echo "UC-04.6 – Sécurité\n";

$repository = new TicketRepository();
$service    = new TicketService($repository, new UserRepository());

$alice = testUser('alice.sec@helpdesk.test');
$bob   = testUser('bob.sec@helpdesk.test');
$tech  = testUser('tech.sec@helpdesk.test', 'technician');

// Apostrophe et tentative d'injection SQL : stockées telles quelles, sans casser la requête
$id = $service->createTicket(new Ticket("L'imprimante d'Alice", "'; DROP TABLE tickets; -- test", 'normal', 'open', (int) $alice['id']));
$row = $repository->findById($id);
check('Titre avec apostrophe enregistré correctement', $row['title'] === "L'imprimante d'Alice");
check('Injection SQL stockée comme simple texte', $row['description'] === "'; DROP TABLE tickets; -- test");
check('La table tickets existe toujours', $repository->findById($id) !== null);

$injected = (new UserRepository())->findByEmail("' OR '1'='1");
check("Injection dans l'e-mail de connexion sans effet", $injected === null);

// XSS
$xss = '<script>alert("xss")</script>';
check('Les balises HTML sont échappées à l\'affichage', e($xss) === '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;');

// CSRF
$_SESSION = [];
$token = Csrf::token();
check('Formulaire sans jeton refusé', !Csrf::isValid(null));
check('Formulaire avec un jeton incorrect refusé', !Csrf::isValid('jeton-incorrect'));
check('Formulaire avec le bon jeton accepté', Csrf::isValid($token));

// Contrôle des droits
$bobUser   = ['id' => (int) $bob['id'], 'role' => 'user'];
$aliceUser = ['id' => (int) $alice['id'], 'role' => 'user'];
$techUser  = ['id' => (int) $tech['id'], 'role' => 'technician'];

expectException("Bob ne peut pas consulter le ticket d'Alice", ForbiddenException::class,
    fn () => $service->getTicketFor($id, $bobUser));
expectException("Bob ne peut pas modifier le ticket d'Alice", ForbiddenException::class,
    fn () => $service->updateTicket($id, ['title' => 'Piraté', 'description' => 'Description piratée', 'priority' => 'low'], $bobUser));
expectException("Bob ne peut pas supprimer le ticket d'Alice", ForbiddenException::class,
    fn () => $service->deleteTicket($id, $bobUser));
expectException("Alice ne peut pas changer le statut de son ticket", ForbiddenException::class,
    fn () => $service->changeStatus($id, 'closed', $aliceUser));

check("Alice consulte son propre ticket", $service->getTicketFor($id, $aliceUser)['id'] == $id);
check('Le technicien consulte le ticket', $service->getTicketFor($id, $techUser)['id'] == $id);
check('Le technicien change le statut', $service->changeStatus($id, 'in_progress', $techUser));
expectException('Statut non prévu refusé', InvalidArgumentException::class,
    fn () => $service->changeStatus($id, 'hacked', $techUser));
check('Le statut en base reste in_progress', $repository->findById($id)['status'] === 'in_progress');
check('Le ticket d\'Alice n\'a pas été modifié par Bob', $repository->findById($id)['title'] === "L'imprimante d'Alice");

$repository->delete($id);

summary();

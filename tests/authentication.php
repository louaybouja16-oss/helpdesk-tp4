<?php

declare(strict_types=1);

/**
 * UC-04.5 – Authentification.   php tests/authentication.php
 */

require __DIR__ . '/helpers.php';

// En ligne de commande, la session est démarrée avant tout affichage.
ini_set('session.use_cookies', '0');
ob_start(); // évite les warnings "headers already sent" en CLI
session_start();

use App\Repositories\UserRepository;
use App\Services\AuthService;

echo "UC-04.5 – Authentification\n";

$user = testUser('auth@helpdesk.test');
$auth = new AuthService(new UserRepository());

check('Le mot de passe est stocké haché', $user['password'] !== 'MotDePasseTest123!' && password_get_info($user['password'])['algo'] !== null);
check('Connexion avec e-mail et mot de passe valides', $auth->authenticate('auth@helpdesk.test', 'MotDePasseTest123!') !== null);
check('Connexion avec un e-mail inconnu refusée', $auth->authenticate('inconnu@helpdesk.test', 'MotDePasseTest123!') === null);
check('Connexion avec un mauvais mot de passe refusée', $auth->authenticate('auth@helpdesk.test', 'mauvais') === null);
check('Le hash seul ne permet pas de se connecter', $auth->authenticate('auth@helpdesk.test', $user['password']) === null);

// Contenu de la session
$auth->login($user);
check('La session contient l\'utilisateur', ($_SESSION['user']['email'] ?? null) === 'auth@helpdesk.test');
check('La session ne contient pas le mot de passe', !isset($_SESSION['user']['password']));

$auth->logout();
check('La déconnexion vide la session', empty($_SESSION));

summary();

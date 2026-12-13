<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\AuthController;

// Déconnexion uniquement en POST avec jeton CSRF.
(new AuthController())->logout();

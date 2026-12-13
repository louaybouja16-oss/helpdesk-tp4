<?php

use App\Security\Csrf;
use App\Security\Session;
use App\View\Labels;

$currentUser = Session::user();
$flash       = Session::pullFlash();
$pageTitle   = $pageTitle ?? 'Helpdesk';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> – Helpdesk</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">Helpdesk</a>

        <?php if ($currentUser !== null): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Afficher le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Tickets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'ticket_create.php' ? 'active' : '' ?>" href="ticket_create.php">Nouveau ticket</a>
                    </li>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 text-white">
                    <span>
                        <?= e($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?>
                        <span class="badge text-bg-secondary"><?= e(Labels::role($currentUser['role'])) ?></span>
                    </span>
                    <form method="post" action="logout.php" class="m-0">
                        <?= Csrf::field() ?>
                        <button class="btn btn-outline-light btn-sm" type="submit">Déconnexion</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container pb-5">
<?php if ($flash !== null): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
<?php endif; ?>

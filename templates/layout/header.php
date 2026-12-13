<?php

use App\Security\Csrf;
use App\Security\Session;

$currentUser = Session::user();
$flash       = Session::pullFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <?php if ($currentUser !== null): ?>
            <div class="d-flex align-items-center gap-3 text-white">
                <span><?= e($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?>
                    <span class="badge bg-secondary"><?= e($currentUser['role']) ?></span></span>
                <form method="post" action="logout.php" class="m-0">
                    <?= Csrf::field() ?>
                    <button class="btn btn-outline-light btn-sm" type="submit">Déconnexion</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
<?php if ($flash !== null): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

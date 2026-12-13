<?php

use App\Entities\Ticket;
use App\Security\Csrf;
use App\View\Labels;
?>
<nav aria-label="Fil d'Ariane">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tickets</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ticket #<?= (int) $ticket['id'] ?></li>
    </ol>
</nav>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h1 class="h4">#<?= (int) $ticket['id'] ?> – <?= e($ticket['title']) ?></h1>
        <p class="text-muted mb-2">
            Créé par <?= e($ticket['firstname'] . ' ' . $ticket['lastname']) ?>
            le <?= e(date('d/m/Y à H:i', strtotime($ticket['created_at']))) ?>
            · mis à jour le <?= e(date('d/m/Y à H:i', strtotime($ticket['updated_at']))) ?>
        </p>
        <p>
            Priorité : <?= Labels::priorityBadge($ticket['priority']) ?>
            &nbsp; Statut : <?= Labels::statusBadge($ticket['status']) ?>
        </p>
        <h2 class="h6">Description</h2>
        <p class="mb-0" style="white-space: pre-line"><?= e($ticket['description']) ?></p>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 align-items-start">
    <a href="index.php" class="btn btn-secondary">Retour à la liste</a>

    <?php if ($canEdit): ?>
        <a href="ticket_edit.php?id=<?= (int) $ticket['id'] ?>" class="btn btn-primary">Modifier</a>
    <?php endif; ?>

    <?php if ($canChangeStatus): ?>
        <form method="post" action="ticket_status.php" class="d-flex gap-2">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
            <label for="status" class="visually-hidden">Nouveau statut</label>
            <select id="status" name="status" class="form-select">
                <?php foreach (Ticket::STATUSES as $status): ?>
                    <option value="<?= e($status) ?>" <?= $status === $ticket['status'] ? 'selected' : '' ?>>
                        <?= e(Labels::status($status)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-warning text-nowrap">Changer le statut</button>
        </form>
    <?php endif; ?>

    <?php if ($canDelete): ?>
        <form method="post" action="ticket_delete.php"
              onsubmit="return confirm('Supprimer définitivement ce ticket ?');">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
            <button type="submit" class="btn btn-outline-danger">Supprimer</button>
        </form>
    <?php endif; ?>
</div>

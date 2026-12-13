<?php

use App\Entities\Ticket;
use App\Security\Csrf;
?>
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h1 class="h4">#<?= (int) $ticket['id'] ?> – <?= e($ticket['title']) ?></h1>
        <p class="text-muted mb-2">
            Par <?= e($ticket['firstname'] . ' ' . $ticket['lastname']) ?>,
            le <?= e($ticket['created_at']) ?> (mis à jour le <?= e($ticket['updated_at']) ?>)
        </p>
        <p>
            <span class="badge bg-info text-dark">Priorité : <?= e($ticket['priority']) ?></span>
            <span class="badge bg-secondary">Statut : <?= e($ticket['status']) ?></span>
        </p>
        <p class="mb-0" style="white-space: pre-line"><?= e($ticket['description']) ?></p>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 align-items-start">
    <a href="index.php" class="btn btn-secondary">Retour</a>

    <?php if ($canEdit): ?>
        <a href="ticket_edit.php?id=<?= (int) $ticket['id'] ?>" class="btn btn-primary">Modifier</a>
    <?php endif; ?>

    <?php if ($canChangeStatus): ?>
        <form method="post" action="ticket_status.php" class="d-flex gap-2">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
            <select name="status" class="form-select">
                <?php foreach (Ticket::STATUSES as $status): ?>
                    <option value="<?= e($status) ?>" <?= $status === $ticket['status'] ? 'selected' : '' ?>>
                        <?= e($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-warning">Changer le statut</button>
        </form>
    <?php endif; ?>

    <?php if ($canDelete): ?>
        <form method="post" action="ticket_delete.php"
              onsubmit="return confirm('Supprimer ce ticket ?');">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    <?php endif; ?>
</div>

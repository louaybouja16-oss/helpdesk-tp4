<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 m-0">Tickets</h1>
    <a href="ticket_create.php" class="btn btn-primary">Nouveau ticket</a>
</div>

<?php if ($tickets === []): ?>
    <p class="text-muted">Aucun ticket pour le moment.</p>
<?php else: ?>
    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Auteur</th>
            <th>Créé le</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td><?= (int) $ticket['id'] ?></td>
                <td><a href="ticket.php?id=<?= (int) $ticket['id'] ?>"><?= e($ticket['title']) ?></a></td>
                <td><?= e($ticket['priority']) ?></td>
                <td><?= e($ticket['status']) ?></td>
                <td><?= e($ticket['firstname'] . ' ' . $ticket['lastname']) ?></td>
                <td><?= e($ticket['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php use App\View\Labels; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 m-0">Tickets</h1>
    <a href="ticket_create.php" class="btn btn-primary">Nouveau ticket</a>
</div>

<?php if ($tickets === []): ?>
    <div class="alert alert-info">Aucun ticket pour le moment. Créez votre première demande.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white shadow-sm">
            <thead class="table-light">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Titre</th>
                <th scope="col">Priorité</th>
                <th scope="col">Statut</th>
                <th scope="col">Auteur</th>
                <th scope="col">Créé le</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td><?= (int) $ticket['id'] ?></td>
                    <td><a href="ticket.php?id=<?= (int) $ticket['id'] ?>"><?= e($ticket['title']) ?></a></td>
                    <td><?= Labels::priorityBadge($ticket['priority']) ?></td>
                    <td><?= Labels::statusBadge($ticket['status']) ?></td>
                    <td><?= e($ticket['firstname'] . ' ' . $ticket['lastname']) ?></td>
                    <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime($ticket['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

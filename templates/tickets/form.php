<?php

use App\Entities\Ticket;
use App\Security\Csrf;
?>
<h1 class="h3 mb-3"><?= e($title) ?></h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= e($action) ?>" class="card card-body shadow-sm">
    <?= Csrf::field() ?>
    <?php if (isset($id)): ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label for="title" class="form-label">Titre</label>
        <input type="text" id="title" name="title" maxlength="180" class="form-control"
               value="<?= e($data['title']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description (10 caractères minimum)</label>
        <textarea id="description" name="description" rows="5" class="form-control"
                  required><?= e($data['description']) ?></textarea>
    </div>

    <div class="mb-3">
        <label for="priority" class="form-label">Priorité</label>
        <select id="priority" name="priority" class="form-select">
            <?php foreach (Ticket::PRIORITIES as $priority): ?>
                <option value="<?= e($priority) ?>" <?= $priority === $data['priority'] ? 'selected' : '' ?>>
                    <?= e($priority) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </div>
</form>

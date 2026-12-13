<?php

use App\Entities\Ticket;
use App\Security\Csrf;
use App\View\Labels;

$invalid  = fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
$feedback = fn (string $field): string => isset($errors[$field])
    ? '<div class="invalid-feedback" id="' . $field . '-error">' . e($errors[$field]) . '</div>'
    : '';
?>
<h1 class="h3 mb-3"><?= e($title) ?></h1>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        Le formulaire contient des erreurs. Corrigez les champs signalés.
        <?php if (isset($errors['global'])): ?>
            <br><?= e($errors['global']) ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="card card-body shadow-sm" novalidate>
    <?= Csrf::field() ?>
    <?php if (isset($id)): ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" maxlength="180" class="form-control<?= $invalid('title') ?>"
               value="<?= e($data['title']) ?>" required aria-describedby="title-error">
        <?= $feedback('title') ?>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
        <textarea id="description" name="description" rows="5" class="form-control<?= $invalid('description') ?>"
                  required aria-describedby="description-help description-error"><?= e($data['description']) ?></textarea>
        <div class="form-text" id="description-help">10 caractères minimum : décrivez le problème rencontré.</div>
        <?= $feedback('description') ?>
    </div>

    <div class="mb-3">
        <label for="priority" class="form-label">Priorité</label>
        <select id="priority" name="priority" class="form-select<?= $invalid('priority') ?>" aria-describedby="priority-error">
            <?php foreach (Ticket::PRIORITIES as $priority): ?>
                <option value="<?= e($priority) ?>" <?= $priority === $data['priority'] ? 'selected' : '' ?>>
                    <?= e(Labels::priority($priority)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= $feedback('priority') ?>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="<?= isset($id) ? 'ticket.php?id=' . (int) $id : 'index.php' ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>

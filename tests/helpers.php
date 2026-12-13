<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$GLOBALS['passed'] = 0;
$GLOBALS['failed'] = 0;

function check(string $label, bool $condition): void
{
    if ($condition) {
        $GLOBALS['passed']++;
        echo "  [OK]    $label\n";
    } else {
        $GLOBALS['failed']++;
        echo "  [ECHEC] $label\n";
    }
}

function expectException(string $label, string $class, callable $callback): void
{
    try {
        $callback();
        check($label . ' (aucune exception levée)', false);
    } catch (Throwable $exception) {
        check($label . ' -> ' . $exception->getMessage(), $exception instanceof $class);
    }
}

function summary(): void
{
    echo "\nRésultat : {$GLOBALS['passed']} réussi(s), {$GLOBALS['failed']} échec(s)\n";
    exit($GLOBALS['failed'] > 0 ? 1 : 0);
}

/**
 * Crée (ou récupère) un utilisateur de test et retourne la ligne SQL.
 */
function testUser(string $email, string $role = 'user'): array
{
    $users = new App\Repositories\UserRepository();
    $user  = $users->findByEmail($email);

    if ($user === null) {
        $users->create(new App\Entities\User(
            'Test',
            ucfirst($role),
            $email,
            password_hash('MotDePasseTest123!', PASSWORD_DEFAULT),
            $role
        ));
        $user = $users->findByEmail($email);
    }

    return $user;
}

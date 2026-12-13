<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Database;
use App\Entities\User;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT *
            FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['email' => $email]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    public function exists(int $id): bool
    {
        return $this->findById($id) !== null;
    }

    /**
     * Enregistre un utilisateur. Le hash doit déjà être calculé (password_hash).
     */
    public function create(User $user): int
    {
        $sql = "
            INSERT INTO users (firstname, lastname, email, password, role)
            VALUES (:firstname, :lastname, :email, :password, :role)
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'firstname' => $user->getFirstname(),
            'lastname'  => $user->getLastname(),
            'email'     => $user->getEmail(),
            'password'  => $user->getPasswordHash(),
            'role'      => $user->getRole(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}

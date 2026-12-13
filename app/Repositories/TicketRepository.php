<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use PDO;

/**
 * Accès aux données des tickets : toutes les requêtes SQL sont ici,
 * toujours préparées dès qu'une valeur variable est utilisée.
 */
class TicketRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findAll(): array
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname
            FROM tickets t
            JOIN users u ON u.id = t.user_id
            ORDER BY t.created_at DESC, t.id DESC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname
            FROM tickets t
            JOIN users u ON u.id = t.user_id
            WHERE t.id = :id
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname
            FROM tickets t
            JOIN users u ON u.id = t.user_id
            WHERE t.user_id = :user_id
            ORDER BY t.created_at DESC, t.id DESC
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(Ticket $ticket): int
    {
        $sql = "
            INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title'       => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority'    => $ticket->getPriority(),
            'status'      => $ticket->getStatus(),
            'user_id'     => $ticket->getUserId(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $ticket->setId($id);

        return $id;
    }

    public function update(Ticket $ticket): bool
    {
        $sql = "
            UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title'       => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority'    => $ticket->getPriority(),
            'status'      => $ticket->getStatus(),
            'id'          => $ticket->getId(),
        ]);

        return $statement->rowCount() > 0;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $statement = $this->pdo->prepare('UPDATE tickets SET status = :status WHERE id = :id');
        $statement->execute(['status' => $status, 'id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}

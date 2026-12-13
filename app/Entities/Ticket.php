<?php

declare(strict_types=1);

namespace App\Entities;

/**
 * Entité Ticket : uniquement des données et des accesseurs, aucun SQL ici.
 */
class Ticket
{
    public const PRIORITIES = ['low', 'normal', 'high', 'urgent'];
    public const STATUSES   = ['open', 'in_progress', 'waiting', 'closed'];

    public function __construct(
        private string $title = '',
        private string $description = '',
        private string $priority = 'normal',
        private string $status = 'open',
        private int $userId = 0,
        private ?int $id = null
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function setPriority(string $priority): void
    {
        $this->priority = $priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }
}

<?php

declare(strict_types=1);

namespace App\Entities;

/**
 * Entité User. Le mot de passe est toujours stocké sous forme de hash.
 */
class User
{
    public const ROLES = ['user', 'technician', 'admin'];

    public function __construct(
        private string $firstname = '',
        private string $lastname = '',
        private string $email = '',
        private string $passwordHash = '',
        private string $role = 'user',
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

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}

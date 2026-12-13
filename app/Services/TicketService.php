<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\AccessControl;
use App\Security\ForbiddenException;
use InvalidArgumentException;

/**
 * Règles métier des tickets. Pas de SQL (repository) et pas de HTML (templates).
 */
class TicketService
{
    public function __construct(
        private TicketRepository $repository,
        private UserRepository $users
    ) {
    }

    /**
     * Crée un ticket après validation et retourne son identifiant.
     */
    public function createTicket(Ticket $ticket): int
    {
        $this->validate($ticket);

        if (!$this->users->exists($ticket->getUserId())) {
            throw new InvalidArgumentException("L'auteur du ticket n'existe pas.");
        }

        // Règle métier : un nouveau ticket est toujours ouvert.
        $ticket->setStatus('open');

        return $this->repository->create($ticket);
    }

    /**
     * Tickets visibles par l'utilisateur connecté.
     */
    public function getTicketsFor(array $user): array
    {
        if (AccessControl::canViewAllTickets($user)) {
            return $this->repository->findAll();
        }

        return $this->repository->findByUserId((int) $user['id']);
    }

    /**
     * Récupère un ticket en vérifiant que l'utilisateur a le droit de le voir.
     */
    public function getTicketFor(int $id, array $user): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new InvalidArgumentException('Ticket introuvable.');
        }

        if (!AccessControl::canViewTicket($user, $ticket)) {
            throw new ForbiddenException("Vous n'avez pas accès à ce ticket.");
        }

        return $ticket;
    }

    /**
     * Modifie titre, description et priorité (auteur, technicien ou admin).
     */
    public function updateTicket(int $id, array $data, array $user): bool
    {
        $existing = $this->getTicketFor($id, $user);

        if (!AccessControl::canEditTicket($user, $existing)) {
            throw new ForbiddenException('Vous ne pouvez pas modifier ce ticket.');
        }

        $ticket = new Ticket(
            (string) ($data['title'] ?? ''),
            (string) ($data['description'] ?? ''),
            (string) ($data['priority'] ?? ''),
            $existing['status'],
            (int) $existing['user_id'],
            $id
        );

        $this->validate($ticket);

        $this->repository->update($ticket);

        return true;
    }

    /**
     * Change le statut (techniciens et administrateurs uniquement).
     */
    public function changeStatus(int $id, string $status, array $user): bool
    {
        $existing = $this->getTicketFor($id, $user);

        if (!AccessControl::canChangeStatus($user)) {
            throw new ForbiddenException('Seul un technicien ou un administrateur peut changer le statut.');
        }

        if (!in_array($status, Ticket::STATUSES, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        if ($existing['status'] === $status) {
            return true;
        }

        return $this->repository->updateStatus($id, $status);
    }

    /**
     * Supprime un ticket (auteur si le ticket est encore ouvert, ou admin).
     */
    public function deleteTicket(int $id, array $user): bool
    {
        $existing = $this->getTicketFor($id, $user);

        if (!AccessControl::canDeleteTicket($user, $existing)) {
            throw new ForbiddenException('Vous ne pouvez pas supprimer ce ticket.');
        }

        return $this->repository->delete($id);
    }

    /**
     * Vérifie toutes les règles et remonte toutes les erreurs en une seule fois.
     */
    private function validate(Ticket $ticket): void
    {
        $errors      = [];
        $title       = trim($ticket->getTitle());
        $description = trim($ticket->getDescription());

        if ($title === '') {
            $errors['title'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($title) > 180) {
            $errors['title'] = 'Le titre ne doit pas dépasser 180 caractères.';
        }

        if (mb_strlen($description) < 10) {
            $errors['description'] = 'La description est trop courte (10 caractères minimum).';
        }

        if (!in_array($ticket->getPriority(), Ticket::PRIORITIES, true)) {
            $errors['priority'] = 'Priorité invalide.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $ticket->setTitle($title);
        $ticket->setDescription($description);
    }
}

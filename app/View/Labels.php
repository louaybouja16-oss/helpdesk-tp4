<?php

declare(strict_types=1);

namespace App\View;

/**
 * Libellés français et badges Bootstrap pour les statuts, priorités et rôles.
 * Purement présentation : aucune règle métier ici.
 */
class Labels
{
    private const STATUSES = [
        'open'        => ['Ouvert', 'text-bg-primary'],
        'in_progress' => ['En cours', 'text-bg-info'],
        'waiting'     => ['En attente', 'text-bg-warning'],
        'closed'      => ['Fermé', 'text-bg-success'],
    ];

    private const PRIORITIES = [
        'low'    => ['Basse', 'text-bg-light border'],
        'normal' => ['Normale', 'text-bg-secondary'],
        'high'   => ['Haute', 'text-bg-warning'],
        'urgent' => ['Urgente', 'text-bg-danger'],
    ];

    private const ROLES = [
        'user'       => 'Utilisateur',
        'technician' => 'Technicien',
        'admin'      => 'Administrateur',
    ];

    public static function status(string $status): string
    {
        return self::STATUSES[$status][0] ?? $status;
    }

    public static function priority(string $priority): string
    {
        return self::PRIORITIES[$priority][0] ?? $priority;
    }

    public static function role(string $role): string
    {
        return self::ROLES[$role] ?? $role;
    }

    public static function statusBadge(string $status): string
    {
        $class = self::STATUSES[$status][1] ?? 'text-bg-secondary';

        return '<span class="badge ' . $class . '">' . e(self::status($status)) . '</span>';
    }

    public static function priorityBadge(string $priority): string
    {
        $class = self::PRIORITIES[$priority][1] ?? 'text-bg-secondary';

        return '<span class="badge ' . $class . '">' . e(self::priority($priority)) . '</span>';
    }
}

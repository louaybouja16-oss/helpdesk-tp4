<?php

declare(strict_types=1);

namespace App\Security;

/**
 * Contrôle des droits, toujours exécuté côté serveur.
 *
 * - user       : voit et modifie ses propres tickets, supprime les siens s'ils sont encore "open"
 * - technician : voit tous les tickets, modifie et change le statut
 * - admin      : tous les droits
 */
class AccessControl
{
    public static function canViewAllTickets(array $user): bool
    {
        return in_array($user['role'], ['technician', 'admin'], true);
    }

    public static function canViewTicket(array $user, array $ticket): bool
    {
        return self::canViewAllTickets($user)
            || (int) $ticket['user_id'] === (int) $user['id'];
    }

    public static function canEditTicket(array $user, array $ticket): bool
    {
        return self::canViewTicket($user, $ticket);
    }

    public static function canChangeStatus(array $user): bool
    {
        return in_array($user['role'], ['technician', 'admin'], true);
    }

    public static function canDeleteTicket(array $user, array $ticket): bool
    {
        if ($user['role'] === 'admin') {
            return true;
        }

        return (int) $ticket['user_id'] === (int) $user['id']
            && $ticket['status'] === 'open';
    }
}

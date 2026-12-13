<?php

declare(strict_types=1);

namespace App\Security;

use RuntimeException;

/**
 * Levée quand un utilisateur tente une action qui ne lui est pas autorisée (HTTP 403).
 */
class ForbiddenException extends RuntimeException
{
}

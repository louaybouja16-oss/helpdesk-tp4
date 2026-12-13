<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

/**
 * Erreurs de validation regroupées par champ (title, description, priority...).
 * Permet d'afficher chaque message à côté du champ concerné.
 */
class ValidationException extends InvalidArgumentException
{
    /**
     * @param array<string, string> $errors
     */
    public function __construct(private array $errors)
    {
        parent::__construct(implode(' ', $errors));
    }

    /**
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}

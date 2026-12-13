<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * Classe de base : affichage des templates et redirections.
 */
abstract class Controller
{
    protected function render(string $template, array $variables = []): void
    {
        $templatesDir = dirname(__DIR__, 2) . '/templates';

        // Les variables sont isolées dans une fonction pour éviter les collisions de noms.
        (static function (string $__file, array $__vars) use ($templatesDir): void {
            extract($__vars, EXTR_SKIP);

            require $templatesDir . '/layout/header.php';
            require $__file;
            require $templatesDir . '/layout/footer.php';
        })($templatesDir . '/' . $template . '.php', $variables);
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function requirePost(): void
    {
        if (!$this->isPost()) {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }
    }

    protected function error(int $code, string $message): never
    {
        http_response_code($code);
        $this->render('error', ['pageTitle' => 'Erreur', 'code' => $code, 'message' => $message]);
        exit;
    }
}

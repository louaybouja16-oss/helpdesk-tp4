<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\AccessControl;
use App\Security\Csrf;
use App\Security\ForbiddenException;
use App\Security\Session;
use App\Services\TicketService;
use App\Services\ValidationException;
use InvalidArgumentException;

/**
 * Reçoit les requêtes HTTP et délègue au service. Aucune requête SQL ici.
 */
class TicketController extends Controller
{
    private TicketService $service;
    private array $user;

    public function __construct()
    {
        $this->user    = Session::requireLogin();
        $this->service = new TicketService(new TicketRepository(), new UserRepository());
    }

    public function index(): void
    {
        $this->render('tickets/index', [
            'pageTitle' => 'Tickets',
            'tickets' => $this->service->getTicketsFor($this->user),
            'user'    => $this->user,
        ]);
    }

    public function show(): void
    {
        $id = $this->idFromRequest($_GET);

        try {
            $ticket = $this->service->getTicketFor($id, $this->user);
        } catch (InvalidArgumentException $exception) {
            $this->error(404, $exception->getMessage());
        } catch (ForbiddenException $exception) {
            $this->error(403, $exception->getMessage());
        }

        $this->render('tickets/show', [
            'pageTitle'       => 'Ticket #' . $id,
            'ticket'          => $ticket,
            'user'            => $this->user,
            'canEdit'         => AccessControl::canEditTicket($this->user, $ticket),
            'canChangeStatus' => AccessControl::canChangeStatus($this->user),
            'canDelete'       => AccessControl::canDeleteTicket($this->user, $ticket),
        ]);
    }

    public function create(): void
    {
        $data   = ['title' => '', 'description' => '', 'priority' => 'normal'];
        $errors = [];

        if ($this->isPost()) {
            Csrf::check();

            $data = $this->formData();

            $ticket = new Ticket(
                $data['title'],
                $data['description'],
                $data['priority'],
                'open',
                (int) $this->user['id']   // l'auteur vient de la session, jamais du formulaire
            );

            try {
                $id = $this->service->createTicket($ticket);
                Session::flash('Ticket créé avec succès.');
                $this->redirect('ticket.php?id=' . $id);
            } catch (ValidationException $exception) {
                $errors = $exception->getErrors();
            } catch (InvalidArgumentException $exception) {
                $errors['global'] = $exception->getMessage();
            }
        }

        $this->render('tickets/form', [
            'pageTitle' => 'Nouveau ticket',
            'data'      => $data,
            'errors'    => $errors,
            'action'    => 'ticket_create.php',
            'title'     => 'Nouveau ticket',
        ]);
    }

    public function edit(): void
    {
        $id     = $this->idFromRequest($this->isPost() ? $_POST : $_GET);
        $errors = [];

        try {
            $ticket = $this->service->getTicketFor($id, $this->user);

            if (!AccessControl::canEditTicket($this->user, $ticket)) {
                throw new ForbiddenException('Vous ne pouvez pas modifier ce ticket.');
            }
        } catch (InvalidArgumentException $exception) {
            $this->error(404, $exception->getMessage());
        } catch (ForbiddenException $exception) {
            $this->error(403, $exception->getMessage());
        }

        $data = [
            'title'       => $ticket['title'],
            'description' => $ticket['description'],
            'priority'    => $ticket['priority'],
        ];

        if ($this->isPost()) {
            Csrf::check();

            $data = $this->formData();

            try {
                $this->service->updateTicket($id, $data, $this->user);
                Session::flash('Ticket modifié.');
                $this->redirect('ticket.php?id=' . $id);
            } catch (ValidationException $exception) {
                $errors = $exception->getErrors();
            } catch (InvalidArgumentException $exception) {
                $errors['global'] = $exception->getMessage();
            } catch (ForbiddenException $exception) {
                $this->error(403, $exception->getMessage());
            }
        }

        $this->render('tickets/form', [
            'pageTitle' => 'Modifier le ticket #' . $id,
            'data'      => $data,
            'errors'    => $errors,
            'action'    => 'ticket_edit.php',
            'id'     => $id,
            'title'  => 'Modifier le ticket #' . $id,
        ]);
    }

    public function changeStatus(): void
    {
        $this->requirePost();
        Csrf::check();

        $id     = $this->idFromRequest($_POST);
        $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';

        try {
            $this->service->changeStatus($id, $status, $this->user);
            Session::flash('Statut mis à jour.');
        } catch (InvalidArgumentException $exception) {
            Session::flash($exception->getMessage(), 'danger');
        } catch (ForbiddenException $exception) {
            $this->error(403, $exception->getMessage());
        }

        $this->redirect('ticket.php?id=' . $id);
    }

    public function delete(): void
    {
        $this->requirePost();
        Csrf::check();

        $id = $this->idFromRequest($_POST);

        try {
            $this->service->deleteTicket($id, $this->user);
            Session::flash('Ticket supprimé.');
        } catch (InvalidArgumentException $exception) {
            $this->error(404, $exception->getMessage());
        } catch (ForbiddenException $exception) {
            $this->error(403, $exception->getMessage());
        }

        $this->redirect('index.php');
    }

    private function formData(): array
    {
        $get = fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';

        return [
            'title'       => $get('title'),
            'description' => $get('description'),
            'priority'    => $get('priority'),
        ];
    }

    private function idFromRequest(array $source): int
    {
        $id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            $this->error(400, 'Identifiant de ticket invalide.');
        }

        return $id;
    }
}

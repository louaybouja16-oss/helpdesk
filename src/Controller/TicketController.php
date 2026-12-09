<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Entity\User;
use App\Exception\InvalidTicketException;
use App\Exception\TicketNotFoundException;
use App\Service\TicketService;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        $tickets = $this->ticketService->getAllTickets();

        return $this->success(array_map(fn (Ticket $ticket) => $this->toArray($ticket), $tickets));
    }

    public function show(int $id): array
    {
        try {
            return $this->success($this->toArray($this->ticketService->getTicket($id)));
        } catch (TicketNotFoundException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create(string $title, string $description, User $requester): array
    {
        try {
            return $this->success($this->toArray($this->ticketService->createTicket($title, $description, $requester)));
        } catch (InvalidTicketException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function close(int $id): array
    {
        try {
            return $this->success($this->toArray($this->ticketService->closeTicket($id)));
        } catch (TicketNotFoundException | InvalidTicketException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function delete(int $id): array
    {
        try {
            $this->ticketService->deleteTicket($id);

            return $this->success('Ticket ' . $id . ' supprime.');
        } catch (TicketNotFoundException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function assign(int $id, User $technician): array
    {
        try {
            return $this->success($this->toArray($this->ticketService->assignTicket($id, $technician)));
        } catch (TicketNotFoundException | InvalidTicketException $e) {
            return $this->error($e->getMessage());
        }
    }

    private function toArray(Ticket $ticket): array
    {
        return [
            'id'          => $ticket->getId(),
            'titre'       => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priorite'    => $ticket->getPriority()->getValue(),
            'statut'      => $ticket->getStatus(),
            'demandeur'   => $ticket->getCreator()->getName(),
            'technicien'  => $ticket->getAssignedTechnician()?->getName(),
        ];
    }

    private function success(mixed $data): array
    {
        return ['success' => true, 'data' => $data];
    }

    private function error(string $message): array
    {
        return ['success' => false, 'error' => $message];
    }
}

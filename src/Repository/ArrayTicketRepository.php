<?php

namespace App\Repository;

use App\Entity\Ticket;

class ArrayTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function __construct(array $initialTickets = [])
    {
        foreach ($initialTickets as $ticket) {
            $this->save($ticket);
        }
    }

    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function delete(int $id): bool
    {
        if (!array_key_exists($id, $this->tickets)) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}

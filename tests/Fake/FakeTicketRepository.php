<?php

namespace Tests\Fake;

use App\Entity\Ticket;
use App\Repository\TicketRepositoryInterface;

class FakeTicketRepository implements TicketRepositoryInterface
{
    public array $tickets = [];

    public int $saveCalls = 0;

    public function __construct(Ticket ...$preparedTickets)
    {
        foreach ($preparedTickets as $ticket) {
            $this->tickets[$ticket->getId()] = $ticket;
        }
    }

    public function save(Ticket $ticket): Ticket
    {
        $this->saveCalls++;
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
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}

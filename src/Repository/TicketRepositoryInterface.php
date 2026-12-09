<?php

namespace App\Repository;

use App\Entity\Ticket;

interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    public function findAll(): array;

    public function delete(int $id): bool;
}

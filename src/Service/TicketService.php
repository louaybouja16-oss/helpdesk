<?php

namespace App\Service;

use App\Entity\Priority;
use App\Entity\Technician;
use App\Entity\Ticket;
use App\Entity\TicketStatus;
use App\Entity\User;
use App\Exception\InvalidTicketException;
use App\Exception\TicketNotFoundException;
use App\Repository\TicketRepositoryInterface;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository,
        private TicketValidator $validator = new TicketValidator()
    ) {
    }

    public function createTicket(
        string $title,
        string $description,
        User $requester,
        ?Priority $priority = null
    ): Ticket {
        if (!$this->validator->isValidTitle($title)) {
            throw new InvalidTicketException('Le titre du ticket ne doit pas etre vide (100 caracteres maximum).');
        }

        if (!$this->validator->isValidDescription($description)) {
            throw new InvalidTicketException('La description du ticket doit etre renseignee.');
        }

        $ticket = new Ticket(
            $this->nextId(),
            $title,
            trim($description),
            $requester,
            $priority,
            TicketStatus::OPEN
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw TicketNotFoundException::withId($id);
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function startTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatusEnum() !== TicketStatus::OPEN) {
            throw new InvalidTicketException('Le ticket ' . $id . " ne peut pas passer en cours : il n'est pas ouvert.");
        }

        $ticket->changeStatus(TicketStatus::IN_PROGRESS);

        return $this->repository->save($ticket);
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->isClosed()) {
            throw new InvalidTicketException('Le ticket ' . $id . ' est deja ferme.');
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw TicketNotFoundException::withId($id);
        }
    }

    public function assignTicket(int $ticketId, User $technician): Ticket
    {
        $ticket = $this->getTicket($ticketId);

        if (!$technician instanceof Technician) {
            throw new InvalidTicketException(
                'Affectation refusee : ' . $technician->getName() . " n'est pas technicien ("
                . $technician->getRole() . ').'
            );
        }

        if ($ticket->isClosed()) {
            throw new InvalidTicketException('Affectation refusee : le ticket ' . $ticketId . ' est ferme.');
        }

        $ticket->assignTo($technician);

        return $this->repository->save($ticket);
    }

    private function nextId(): int
    {
        $ids = array_map(fn (Ticket $ticket) => $ticket->getId(), $this->repository->findAll());

        return $ids === [] ? 1 : max($ids) + 1;
    }
}

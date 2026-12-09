<?php

namespace App\Entity;

use App\Contract\AssignableInterface;
use App\Contract\NotifiableInterface;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class Ticket implements NotifiableInterface, AssignableInterface
{
    public readonly int $id;
    private string $title;
    private string $description;
    private Priority $priority;
    private TicketStatus $status;
    private readonly DateTimeImmutable $createdAt;

    private User $creator;
    private ?Technician $technician = null;

    private array $comments = [];
    private TicketHistory $history;

    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator,
        ?Priority $priority = null,
        TicketStatus|string $status = TicketStatus::OPEN
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;
        $this->history = new TicketHistory();
        $this->priority = $priority ?? new Priority('normale');
        $this->changeTitle($title);
        $this->changeStatus($status);
        $this->createdAt = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));

        $this->recordEvent(TicketEvent::CREATION, 'Ticket cree par ' . $creator->getName());
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): Priority
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status->value;
    }

    public function getStatusEnum(): TicketStatus
    {
        return $this->status;
    }

    public function isClosed(): bool
    {
        return $this->status === TicketStatus::CLOSED;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format('d/m/Y H:i');
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(User $user): void
    {
        if (!$user instanceof Technician) {
            throw new InvalidArgumentException(
                'Seul un technicien peut etre affecte a un ticket (' . $user->getRole() . ' refuse).'
            );
        }

        $this->technician = $user;
        $this->recordEvent(TicketEvent::ASSIGNATION, 'Ticket affecte a ' . $user->getName());
    }

    public function getAssignee(): ?User
    {
        return $this->technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->technician;
    }

    public function unassign(): void
    {
        if ($this->technician !== null) {
            $this->recordEvent(TicketEvent::ASSIGNATION, 'Affectation retiree a ' . $this->technician->getName());
        }

        $this->technician = null;
    }

    public function addComment(Comment $comment): void
    {
        if ($comment->getTicket() !== $this) {
            throw new InvalidArgumentException('Ce commentaire appartient a un autre ticket.');
        }

        $this->comments[] = $comment;
        $this->recordEvent(TicketEvent::COMMENTAIRE, 'Commentaire ajoute par ' . $comment->getAuthor()->getName());
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function countComments(): int
    {
        return count($this->comments);
    }

    public function getHistory(): TicketHistory
    {
        return $this->history;
    }

    private function recordEvent(string $type, string $description): void
    {
        $this->history->addEvent(new TicketEvent($this->history->count() + 1, $type, $description));
    }

    public function getNotificationMessage(): string
    {
        $etats = [
            'ouvert'   => 'ouvert',
            'en_cours' => 'en cours de traitement',
            'ferme'    => 'ferme',
        ];

        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement '
            . $etats[$this->status->value] . '.';
    }

    public function display(): void
    {
        $technicien = $this->technician === null
            ? '(aucun technicien affecte)'
            : $this->technician->getDisplayName() . ' - ' . $this->technician->getSpeciality();

        echo "----------------------------------------" . PHP_EOL;
        echo "Ticket #" . $this->id . PHP_EOL;
        echo "Titre       : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorite    : " . $this->priority->getValue() . PHP_EOL;
        echo "Etat        : " . $this->status->value . PHP_EOL;
        echo "Cree le     : " . $this->getFormattedCreationDate() . PHP_EOL;
        echo "Createur    : " . $this->creator->getDisplayName() . PHP_EOL;
        echo "Technicien  : " . $technicien . PHP_EOL;
        echo "Commentaires (" . $this->countComments() . ") :" . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo "  - " . $comment->getAuthor()->getName() . " : " . $comment->getContent() . PHP_EOL;
        }
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Titre invalide : le titre ne peut pas etre vide.');
        }

        $this->title = trim($newTitle);
    }

    public function changePriority(Priority $priority): void
    {
        $this->priority = $priority;
    }

    public function changeStatus(TicketStatus|string $status): void
    {
        if (is_string($status)) {
            $value = $status;
            $status = TicketStatus::tryFrom($value);

            if ($status === null) {
                throw new InvalidArgumentException('Etat invalide : ' . $value);
            }
        }

        if (isset($this->status) && $this->status !== $status) {
            $this->recordEvent(
                TicketEvent::STATUT,
                'Statut change : ' . $this->status->value . ' -> ' . $status->value
            );
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->changeStatus(TicketStatus::CLOSED);
    }
}

<?php

namespace App\Entity;

use App\Contract\NotifiableInterface;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class Comment implements NotifiableInterface
{
    private int $id;
    private Ticket $ticket;
    private User $author;
    private string $content;
    private DateTimeImmutable $createdAt;

    public function __construct(int $id, Ticket $ticket, User $author, string $content)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException('Commentaire invalide : le contenu ne peut pas etre vide.');
        }

        $this->id = $id;
        $this->ticket = $ticket;
        $this->author = $author;
        $this->content = trim($content);
        $this->createdAt = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTicket(): Ticket
    {
        return $this->ticket;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute au ticket #' . $this->ticket->getId()
            . ' par ' . $this->author->getName() . '.';
    }
}

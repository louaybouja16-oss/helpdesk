<?php

namespace App\Entity;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class TicketEvent
{
    public const CREATION = 'CREATION';
    public const ASSIGNATION = 'ASSIGNATION';
    public const COMMENTAIRE = 'COMMENTAIRE';
    public const STATUT = 'STATUT';

    private int $id;
    private string $type;
    private string $description;
    private DateTimeImmutable $createdAt;

    public function __construct(int $id, string $type, string $description)
    {
        if (trim($type) === '') {
            throw new InvalidArgumentException("Type d'evenement invalide : il ne peut pas etre vide.");
        }

        $this->id = $id;
        $this->type = $type;
        $this->description = $description;
        $this->createdAt = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}

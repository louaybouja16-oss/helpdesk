<?php

namespace App\Entity;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class Ticket
{
    public const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

    public readonly int $id;
    private string $title;
    private string $description;
    private Priority $priority;
    private string $status;
    private readonly DateTimeImmutable $createdAt;

    public function __construct(
        int $id,
        string $title,
        string $description,
        Priority $priority,
        string $status = 'ouvert'
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->priority = $priority;
        $this->changeTitle($title);
        $this->changeStatus($status);
        $this->createdAt = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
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
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format('d/m/Y H:i');
    }

    public function display(): void
    {
        echo "----------------------------------------" . PHP_EOL;
        echo "Ticket #" . $this->id . PHP_EOL;
        echo "Titre       : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorite    : " . $this->priority->getValue() . PHP_EOL;
        echo "Etat        : " . $this->status . PHP_EOL;
        echo "Cree le     : " . $this->getFormattedCreationDate() . PHP_EOL;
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

    public function changeStatus(string $status): void
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide : ' . $status);
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }
}

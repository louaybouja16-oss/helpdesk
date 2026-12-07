<?php

class Computer
{
    private int $id;
    private string $brand;
    private string $model;
    private bool $isWorking;
    private DateTimeImmutable $purchaseDate;

    public function __construct(
        int $id,
        string $brand,
        string $model,
        bool $isWorking,
        DateTimeImmutable $purchaseDate
    ) {
        $this->id = $id;
        $this->brand = $brand;
        $this->model = $model;
        $this->isWorking = $isWorking;
        $this->purchaseDate = $purchaseDate;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPurchaseDate(): DateTimeImmutable
    {
        return $this->purchaseDate;
    }

    public function getDescription(): string
    {
        $etat = $this->isWorking ? 'operationnel' : 'hors service';

        return 'Ordinateur #' . $this->id . ' - ' . $this->brand . ' ' . $this->model
            . ' (achete le ' . $this->purchaseDate->format('d/m/Y') . ') - ' . $etat;
    }

    public function isOperational(): bool
    {
        return $this->isWorking;
    }

    public function markAsOutOfService(): void
    {
        $this->isWorking = false;
    }
}

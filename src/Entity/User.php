<?php

namespace App\Entity;

use InvalidArgumentException;

abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Nom invalide : le nom ne peut pas etre vide.');
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide : ' . $email);
        }

        $this->id = $id;
        $this->name = trim($name);
        $this->email = $email;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->getRole() . ')';
    }

    abstract public function getRole(): string;
}

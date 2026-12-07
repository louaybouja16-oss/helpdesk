<?php

namespace App\Entity;

use InvalidArgumentException;

class Priority
{
    public const LEVELS = ['basse', 'normale', 'haute', 'critique'];

    private string $value;

    public function __construct(string $value)
    {
        if (!in_array($value, self::LEVELS, true)) {
            throw new InvalidArgumentException('Priorite invalide : ' . $value);
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getLevel(): int
    {
        return array_search($this->value, self::LEVELS, true);
    }

    public function equals(Priority $other): bool
    {
        return $this->value === $other->value;
    }

    public function isHigherThan(Priority $other): bool
    {
        return $this->getLevel() > $other->getLevel();
    }
}

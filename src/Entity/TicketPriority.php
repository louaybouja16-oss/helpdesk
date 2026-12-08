<?php

namespace App\Entity;

class TicketPriority
{
    public const LOW = 'low';
    public const NORMAL = 'normal';
    public const HIGH = 'high';
    public const URGENT = 'urgent';

    public static function getAll(): array
    {
        return [self::LOW, self::NORMAL, self::HIGH, self::URGENT];
    }

    public static function isValid(string $priority): bool
    {
        return in_array($priority, self::getAll(), true);
    }
}

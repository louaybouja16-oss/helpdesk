<?php

namespace App\Exception;

use RuntimeException;

class TicketNotFoundException extends RuntimeException
{
    public static function withId(int $id): self
    {
        return new self('Ticket introuvable : identifiant ' . $id . '.');
    }
}

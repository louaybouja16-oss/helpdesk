<?php

namespace App\Service;

use InvalidArgumentException;

final class TicketReferenceGenerator
{
    public function generate(int $ticketId): string
    {
        if ($ticketId < 1 || $ticketId > 99999) {
            throw new InvalidArgumentException('Identifiant hors limites (1 a 99999) : ' . $ticketId);
        }

        return 'TICKET-' . str_pad((string) $ticketId, 5, '0', STR_PAD_LEFT);
    }
}

<?php

namespace App\Service;

class TicketValidator
{
    final public function isValidTitle(string $title): bool
    {
        $title = trim($title);

        return $title !== '' && mb_strlen($title) <= 100;
    }

    public function isValidDescription(string $description): bool
    {
        return trim($description) !== '';
    }
}

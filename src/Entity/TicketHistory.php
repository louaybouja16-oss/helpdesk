<?php

namespace App\Entity;

class TicketHistory
{
    private array $events = [];

    public function addEvent(TicketEvent $event): void
    {
        $this->events[] = $event;
    }

    public function getEvents(): array
    {
        return $this->events;
    }

    public function getEventsByType(string $type): array
    {
        return array_values(array_filter(
            $this->events,
            fn(TicketEvent $event) => $event->getType() === $type
        ));
    }

    public function count(): int
    {
        return count($this->events);
    }
}

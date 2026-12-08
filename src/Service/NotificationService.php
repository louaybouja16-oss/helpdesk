<?php

namespace App\Service;

use App\Contract\NotificationChannelInterface;

class NotificationService
{
    public function __construct(
        private NotificationChannelInterface $channel
    ) {}

    public function notify(string $recipient, string $message): void
    {
        $this->channel->send($recipient, $message);
    }
}

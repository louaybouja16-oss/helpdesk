<?php

namespace App\Contract;

interface NotificationChannelInterface
{
    public function send(string $recipient, string $message): void;
}

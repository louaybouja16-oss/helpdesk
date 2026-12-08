<?php

namespace App\Notification;

use App\Contract\NotificationChannelInterface;

class InAppNotificationChannel implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        echo "[APPLICATION] Pour " . $recipient . " | " . $message . PHP_EOL;
    }
}

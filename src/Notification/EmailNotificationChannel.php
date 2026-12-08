<?php

namespace App\Notification;

use App\Contract\NotificationChannelInterface;

class EmailNotificationChannel implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        echo "[E-MAIL] A : " . $recipient . " | " . $message . PHP_EOL;
    }
}

<?php

namespace App\Notification;

use App\Contract\NotificationChannelInterface;

class SmsNotificationChannel implements NotificationChannelInterface
{
    public function send(string $recipient, string $message): void
    {
        echo "[SMS] Vers " . $recipient . " | " . $message . PHP_EOL;
    }
}

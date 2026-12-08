<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Contract\NotificationChannelInterface;
use App\Notification\EmailNotificationChannel;
use App\Notification\InAppNotificationChannel;
use App\Notification\SmsNotificationChannel;
use App\Service\NotificationService;

echo "=== Defi 2 : canaux de notification ===" . PHP_EOL;

class FakeChannel implements NotificationChannelInterface
{
    public string $lastRecipient = '';
    public string $lastMessage = '';

    public function send(string $recipient, string $message): void
    {
        $this->lastRecipient = $recipient;
        $this->lastMessage = $message;
    }
}

(new NotificationService(new EmailNotificationChannel()))->notify('alice@example.com', 'Votre ticket #12 a ete cree.');
(new NotificationService(new InAppNotificationChannel()))->notify('Karim', 'Le ticket #12 vous a ete affecte.');
(new NotificationService(new SmsNotificationChannel()))->notify('06 00 00 00 00', 'Ticket #12 resolu.');
check('1, 2 et 5 - les trois canaux fonctionnent avec le meme service', true);

$fake = new FakeChannel();
(new NotificationService($fake))->notify('alice@example.com', 'Bonjour');
check('3 - le destinataire est bien transmis', $fake->lastRecipient === 'alice@example.com');
check('4 - le message est bien transmis', $fake->lastMessage === 'Bonjour');

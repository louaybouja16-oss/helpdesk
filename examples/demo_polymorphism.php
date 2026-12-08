<?php

require_once __DIR__ . '/../src/bootstrap.php';

use App\Contract\NotifiableInterface;
use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Technician;
use App\Entity\Ticket;

function displayNotification(NotifiableInterface $item): void
{
    echo "[Notification] " . $item->getNotificationMessage() . PHP_EOL;
}

$alice = new Client(1, 'Alice Martin', 'alice@example.com');
$karim = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Systeme');

$ticket = new Ticket(12, 'Connexion impossible', 'Le Wi-Fi refuse la connexion.', $alice);
$comment = new Comment(1, $ticket, $karim, 'Je regarde ca tout de suite.');
$ticket->addComment($comment);

echo "=== Appels separes ===" . PHP_EOL;
displayNotification($ticket);
displayNotification($comment);

echo PHP_EOL . "=== Collection d'objets notifiables ===" . PHP_EOL;
$ticket2 = new Ticket(13, 'Imprimante hors service', "L'imprimante du 2e etage n'imprime plus.", $alice);
$ticket2->close();

$items = [$ticket, $comment, $ticket2];

foreach ($items as $item) {
    displayNotification($item);
}

<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Contract\NotifiableInterface;
use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Ticket;

echo "=== Activite 3 : interface et polymorphisme ===" . PHP_EOL;

function getNotification(NotifiableInterface $item): string
{
    return $item->getNotificationMessage();
}

$alice = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Wi-Fi en panne.', $alice);
$comment = new Comment(1, $ticket, $alice, 'Toujours en panne.');

check('1 - Ticket implemente NotifiableInterface', $ticket instanceof NotifiableInterface);
check('2 - Comment implemente NotifiableInterface', $comment instanceof NotifiableInterface);

$messageTicket = getNotification($ticket);
$messageComment = getNotification($comment);
echo "   " . $messageTicket . PHP_EOL;
echo "   " . $messageComment . PHP_EOL;

check('3 - le ticket retourne un message non vide', $messageTicket !== '');
check('3 - le commentaire retourne un message non vide', $messageComment !== '');
check('4 - message du ticket : id + titre + etat', $messageTicket === 'Le ticket #12 "Connexion impossible" est actuellement ouvert.');
check('5 - message du commentaire : numero du ticket', str_contains($messageComment, 'ticket #12'));

$ticket->close();
check('Le message suit l\'etat du ticket', str_contains(getNotification($ticket), 'ferme'));

$messages = [];
foreach ([$ticket, $comment] as $item) {
    $messages[] = getNotification($item);
}
check('6 - la collection de notifiables est parcourue', count($messages) === 2);

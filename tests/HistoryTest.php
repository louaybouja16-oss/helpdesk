<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Technician;
use App\Entity\Ticket;
use App\Entity\TicketEvent;
use App\Entity\TicketHistory;

echo "=== Defi 1 : historique seul ===" . PHP_EOL;

$history = new TicketHistory();
$e1 = new TicketEvent(1, 'CREATION', 'Ticket cree par Alice');
$e2 = new TicketEvent(2, 'ASSIGNATION', 'Ticket affecte a Karim');
$e3 = new TicketEvent(3, 'COMMENTAIRE', 'Commentaire de Karim');
$history->addEvent($e1);
$history->addEvent($e2);
$history->addEvent($e3);

check('1 et 2 - trois evenements', $history->count() === 3);
check('3 - ordre d\'ajout respecte', $history->getEvents() === [$e1, $e2, $e3]);
check('4 - filtre ASSIGNATION', $history->getEventsByType('ASSIGNATION') === [$e2]);
check('5 - filtre sans resultat = tableau vide', $history->getEventsByType('SUPPRESSION') === []);
check('La date est un DateTimeImmutable', $e1->getCreatedAt() instanceof DateTimeImmutable);

echo PHP_EOL . "=== Defi 1 : historique automatique d'un ticket ===" . PHP_EOL;

$alice = new Client(1, 'Alice Martin', 'alice@example.com');
$karim = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Wi-Fi en panne.', $alice);
$ticket->assignTo($karim);
$ticket->addComment(new Comment(1, $ticket, $karim, 'Je regarde.'));
$ticket->close();

foreach ($ticket->getHistory()->getEvents() as $event) {
    echo "   #" . $event->getId() . " [" . $event->getType() . "] " . $event->getDescription() . PHP_EOL;
}

$types = array_map(fn(TicketEvent $e) => $e->getType(), $ticket->getHistory()->getEvents());
check('Creation, affectation, commentaire et statut enregistres', $types === ['CREATION', 'ASSIGNATION', 'COMMENTAIRE', 'STATUT']);

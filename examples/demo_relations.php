<?php

require_once __DIR__ . '/../src/bootstrap.php';

use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Priority;
use App\Entity\Technician;
use App\Entity\Ticket;

$alice = new Client(1, 'Alice Martin', 'alice@example.com');

$karim = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');

$ticket = new Ticket(12, 'Connexion impossible', 'Le Wi-Fi refuse la connexion depuis ce matin.', $alice, new Priority('haute'));

echo "=== Ticket juste cree ===" . PHP_EOL;
$ticket->display();

$ticket->assignTo($karim);
$ticket->changeStatus('en_cours');

$ticket->addComment(new Comment(1, $ticket, $alice, "J'ai redemarre la box, rien ne change."));
$ticket->addComment(new Comment(2, $ticket, $karim, 'Je passe sur votre poste dans 10 minutes.'));

echo PHP_EOL . "=== Apres affectation et commentaires ===" . PHP_EOL;
$ticket->display();

echo PHP_EOL . "Le createur du ticket est : " . $ticket->getCreator()->getName() . PHP_EOL;
echo "Il est suivi par : " . $ticket->getAssignedTechnician()->getName() . PHP_EOL;

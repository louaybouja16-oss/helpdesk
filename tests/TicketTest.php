<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Technician;
use App\Entity\Ticket;

echo "=== Activite 1 : relations entre objets ===" . PHP_EOL;

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');
$ticket = new Ticket(1, 'Connexion impossible', 'Wi-Fi en panne.', $user);

check('1 - le createur est bien l\'utilisateur attendu', $ticket->getCreator() === $user);

check('3 - sans affectation, le technicien vaut null', $ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
check('2 - le technicien affecte est bien celui choisi', $ticket->getAssignedTechnician() === $technician);

$ticket->unassign();
check('unassign() retire bien le technicien', $ticket->getAssignedTechnician() === null);

check('La collection de commentaires est vide au depart', $ticket->getComments() === []);

$c1 = new Comment(1, $ticket, $user, 'Premier commentaire');
$c2 = new Comment(2, $ticket, $technician, 'Deuxieme commentaire');
$ticket->addComment($c1);
$ticket->addComment($c2);

check('4 et 5 - deux commentaires ajoutes', count($ticket->getComments()) === 2);
check('6 - les commentaires sont ceux ajoutes, dans l\'ordre', $ticket->getComments() === [$c1, $c2]);

$autreTicket = new Ticket(2, 'Autre', 'Autre ticket.', $user);
checkThrows(
    'Un commentaire d\'un autre ticket est refuse',
    fn() => $ticket->addComment(new Comment(3, $autreTicket, $user, 'Pas le bon ticket')),
    InvalidArgumentException::class
);

checkThrows('Propriete privee $creator inaccessible', fn() => $ticket->creator, Error::class);

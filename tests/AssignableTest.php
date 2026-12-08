<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Contract\AssignableInterface;
use App\Entity\Client;
use App\Entity\Technician;
use App\Entity\Ticket;
use App\Entity\User;

echo "=== Defi 3 : AssignableInterface ===" . PHP_EOL;

function assignResource(AssignableInterface $item, User $user): void
{
    $item->assignTo($user);
}

$alice = new Client(1, 'Alice Martin', 'alice@example.com');
$karim = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Wi-Fi en panne.', $alice);

check('Ticket implemente AssignableInterface', $ticket instanceof AssignableInterface);
check('Personne au depart', $ticket->getAssignee() === null);

assignResource($ticket, $karim);
check('Affectation via le contrat', $ticket->getAssignee() === $karim);
check('Meme resultat que getAssignedTechnician()', $ticket->getAssignedTechnician() === $karim);

checkThrows('Un client ne peut pas etre affecte', fn() => assignResource($ticket, $alice), InvalidArgumentException::class);

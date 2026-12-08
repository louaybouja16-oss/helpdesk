<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\Client;
use App\Entity\Priority;
use App\Entity\Ticket;

$createur = new Client(1, 'Sophie Martin', 'sophie.martin@entreprise.fr');

echo "=== A4 : namespace App\\Entity ===" . PHP_EOL;
$ticket1 = new Ticket(1, 'Ordinateur ne demarre plus', 'Ecran noir.', $createur, new Priority('haute'));
$ticket2 = new Ticket(2, 'Probleme de connexion Wi-Fi', 'Deconnexions.', $createur, new Priority('normale'));
$ticket1->display();
check('Classe chargee via son namespace', get_class($ticket1) === 'App\Entity\Ticket');

echo PHP_EOL . "=== A1 : date de creation automatique ===" . PHP_EOL;
check('Ticket 1 possede une date', $ticket1->getCreatedAt() instanceof DateTimeImmutable);
check('Ticket 2 possede une date', $ticket2->getCreatedAt() instanceof DateTimeImmutable);
check(
    'Format d/m/Y H:i (' . $ticket1->getFormattedCreationDate() . ')',
    preg_match('#^\d{2}/\d{2}/\d{4} \d{2}:\d{2}$#', $ticket1->getFormattedCreationDate()) === 1
);
checkThrows('La date ne peut pas etre modifiee depuis l\'exterieur', function () use ($ticket1) {
    $ticket1->createdAt = new DateTimeImmutable('2000-01-01');
}, Error::class);

echo PHP_EOL . "=== A2 : classe Priority ===" . PHP_EOL;
$haute = new Priority('haute');
$critique = new Priority('critique');
check('Priorite valide creee', $haute->getValue() === 'haute');
checkThrows('Priorite invalide refusee', fn() => new Priority('urgente++'), InvalidArgumentException::class);
check('critique est plus haute que haute', $critique->isHigherThan($haute));
check('haute n\'est pas plus haute que critique', !$haute->isHigherThan($critique));
check('Deux priorites "haute" sont egales', $haute->equals(new Priority('haute')));
$ticket2->changePriority($critique);
check('Objet Priority utilise dans un ticket', $ticket2->getPriority()->getValue() === 'critique');

echo PHP_EOL . "=== A3 : identifiant readonly ===" . PHP_EOL;
check('Lecture de l\'identifiant', $ticket1->id === 1 && $ticket1->getId() === 1);

checkThrows('Modification de l\'identifiant refusee', function () use ($ticket1) {
    $ticket1->id = 99;
}, Error::class);
check('L\'identifiant est toujours 1', $ticket1->getId() === 1);

<?php

require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

echo "=== Activite 2 : creer deux objets Ticket ===" . PHP_EOL;

$ticket1 = new Ticket(1, 'Ordinateur ne demarre plus', 'Le PC du poste 12 reste sur ecran noir.', 'haute', 'ouvert');
$ticket2 = new Ticket(2, "Impossible d'acceder a la messagerie", 'Erreur de mot de passe sur Outlook.', 'normale', 'en_cours');

echo "Ticket 1 : " . $ticket1->getTitle() . PHP_EOL;
echo "Ticket 2 : " . $ticket2->getTitle() . PHP_EOL;

check('T01 - un objet Ticket est cree', $ticket1 instanceof Ticket);
check('T02 - identifiants differents', $ticket1->getId() !== $ticket2->getId());
check('T02 - titres differents', $ticket1->getTitle() !== $ticket2->getTitle());

$ticket1->changePriority('critique');
check('T02 - modifier ticket1 ne change pas ticket2', $ticket2->getPriority() === 'normale');

echo PHP_EOL . "=== Activite 3 : methodes metier (scenario imprimante) ===" . PHP_EOL;

$imprimante = new Ticket(3, 'Probleme imprimante', "L'imprimante du 2e etage n'imprime plus.", 'normale', 'ouvert');
echo "Avant :" . PHP_EOL;
$imprimante->display();

$imprimante->changeTitle('Imprimante hors service');
$imprimante->changePriority('haute');
$imprimante->close();

echo "Apres :" . PHP_EOL;
$imprimante->display();

check('T04 - titre modifie', $imprimante->getTitle() === 'Imprimante hors service');
check('T05 - priorite modifiee', $imprimante->getPriority() === 'haute');
check('T08 - ticket ferme', $imprimante->getStatus() === 'ferme');

echo PHP_EOL . "=== Activite 4 : encapsulation et regles metier ===" . PHP_EOL;

$ticket = new Ticket(4, 'Probleme de connexion Wi-Fi', 'Le Wi-Fi se deconnecte souvent.', 'normale');

check('T03 - getTitle() retourne le titre', $ticket->getTitle() === 'Probleme de connexion Wi-Fi');

$ticket->changeTitle('Wi-Fi instable en salle B');
check('T04 - titre valide accepte', $ticket->getTitle() === 'Wi-Fi instable en salle B');

checkThrows('T07 - titre vide refuse', fn() => $ticket->changeTitle(''), InvalidArgumentException::class);
checkThrows('T07 - titre avec espaces refuse', fn() => $ticket->changeTitle('    '), InvalidArgumentException::class);
check('T07 - le titre n\'a pas ete modifie', $ticket->getTitle() === 'Wi-Fi instable en salle B');

checkThrows('T06 - priorite "urgente++" refusee', fn() => $ticket->changePriority('urgente++'), InvalidArgumentException::class);
check('T06 - la priorite n\'a pas ete modifiee', $ticket->getPriority() === 'normale');

$ticket->changePriority('critique');
check('T05 - priorite "critique" acceptee', $ticket->getPriority() === 'critique');

checkThrows('Etat inconnu refuse', fn() => $ticket->changeStatus('termine'), InvalidArgumentException::class);
checkThrows('Creation avec priorite invalide refusee', fn() => new Ticket(9, 'Test', 'Test', 'urgente'), InvalidArgumentException::class);

checkThrows('T09 - lecture directe de $ticket->title refusee', fn() => $ticket->title, Error::class);
checkThrows('T09 - ecriture directe de $ticket->priority refusee', function () use ($ticket) {
    $ticket->priority = 'priorite_inconnue';
}, Error::class);

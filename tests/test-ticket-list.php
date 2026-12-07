<?php

require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

echo "=== Activite C4 : collection d'objets Ticket ===" . PHP_EOL;

function afficherListe(array $tickets): int
{
    echo "Liste des tickets :" . PHP_EOL;
    if (count($tickets) === 0) {
        echo "  (aucun ticket)" . PHP_EOL;
    }
    foreach ($tickets as $ticket) {
        echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . PHP_EOL;
    }

    echo "Nombre total de tickets : " . count($tickets) . PHP_EOL;

    echo "Tickets critiques :" . PHP_EOL;
    $nbCritiques = 0;
    foreach ($tickets as $ticket) {
        if ($ticket->getPriority() === 'critique') {
            echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . PHP_EOL;
            $nbCritiques++;
        }
    }
    if ($nbCritiques === 0) {
        echo "  (aucun ticket critique)" . PHP_EOL;
    }

    return $nbCritiques;
}

echo PHP_EOL . "--- Cas 1 : aucun ticket ---" . PHP_EOL;
check('0 critique', afficherListe([]) === 0);

echo PHP_EOL . "--- Cas 2 : un ticket ---" . PHP_EOL;
$un = [new Ticket(1, 'Souris defectueuse', 'La souris ne clique plus.', 'basse')];
check('1 ticket, 0 critique', count($un) === 1 && afficherListe($un) === 0);

echo PHP_EOL . "--- Cas 3 : plusieurs tickets ---" . PHP_EOL;
$plusieurs = [
    new Ticket(1, 'Ordinateur ne demarre plus', 'Ecran noir.', 'haute'),
    new Ticket(2, 'Probleme de connexion Wi-Fi', 'Deconnexions.', 'normale'),
    new Ticket(3, 'Acces a la messagerie impossible', 'Mot de passe refuse.', 'critique'),
    new Ticket(4, 'Installer un logiciel', 'Installer VS Code.', 'basse'),
];
check('4 tickets, 1 critique', count($plusieurs) === 4 && afficherListe($plusieurs) === 1);

echo PHP_EOL . "--- Cas 4 : plusieurs tickets dont deux critiques ---" . PHP_EOL;
$plusieurs[] = new Ticket(5, 'Serveur de fichiers inaccessible', 'Partage reseau en panne.', 'critique');
check('5 tickets, 2 critiques', count($plusieurs) === 5 && afficherListe($plusieurs) === 2);

<?php

require_once __DIR__ . '/src/Ticket.php';
require_once __DIR__ . '/src/Utilisateur.php';

echo "Bienvenue dans le projet Helpdesk !" . PHP_EOL . PHP_EOL;

$collaborateur = new Utilisateur(1, 'Martin', 'Sophie', 'sophie.martin@entreprise.fr');
echo "Demandes signalees par :" . PHP_EOL;
$collaborateur->display();
echo PHP_EOL;

$tickets = [
    new Ticket(1, 'Ordinateur ne demarre plus', "Le PC reste bloque sur l'ecran noir au demarrage.", 'haute', 'ouvert'),
    new Ticket(2, 'Probleme de connexion Wi-Fi', 'Le Wi-Fi se deconnecte toutes les 10 minutes.', 'normale', 'ouvert'),
    new Ticket(3, 'Acces a la messagerie impossible', 'Message "mot de passe incorrect" sur la messagerie.', 'critique', 'ouvert'),
];

echo "===== ETAT INITIAL =====" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}

echo PHP_EOL . "===== MODIFICATIONS =====" . PHP_EOL;

$tickets[1]->changePriority('haute');
echo "- Ticket #2 : priorite passee a 'haute'" . PHP_EOL;

$tickets[0]->changeTitle('PC du poste 12 hors service');
echo "- Ticket #1 : titre modifie" . PHP_EOL;

$tickets[2]->close();
echo "- Ticket #3 : ferme" . PHP_EOL;

try {
    $tickets[1]->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo "- Ticket #2 : modification refusee (" . $e->getMessage() . ")" . PHP_EOL;
}

echo PHP_EOL . "===== ETAT FINAL =====" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}

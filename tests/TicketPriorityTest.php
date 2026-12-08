<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\TicketPriority;

echo "=== Activite 6 : constantes et methodes statiques ===" . PHP_EOL;

echo "   Priorites : " . implode(', ', TicketPriority::getAll()) . PHP_EOL;

check('getAll() retourne 4 priorites', count(TicketPriority::getAll()) === 4);
check('La constante URGENT vaut "urgent"', TicketPriority::URGENT === 'urgent');

$valeurs = [
    'low'      => true,
    'normal'   => true,
    'urgent'   => true,
    'critical' => false,
    ''         => false,
];

foreach ($valeurs as $valeur => $attendu) {
    $affichage = $valeur === '' ? '(chaine vide)' : $valeur;
    check($affichage . ' -> ' . ($attendu ? 'valide' : 'invalide'), TicketPriority::isValid($valeur) === $attendu);
}

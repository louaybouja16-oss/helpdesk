<?php

require_once __DIR__ . '/../src/Computer.php';
require_once __DIR__ . '/helpers.php';

echo "=== Activite C1 : classe Computer ===" . PHP_EOL;

$pc1 = new Computer(1, 'Dell', 'Latitude 5440', true, new DateTimeImmutable('2024-03-15'));
$pc2 = new Computer(2, 'HP', 'EliteBook 840', false, new DateTimeImmutable('2021-09-01'));

echo $pc1->getDescription() . PHP_EOL;
echo $pc2->getDescription() . PHP_EOL;

check('Ordinateur operationnel', $pc1->isOperational() === true);
check('Ordinateur hors service', $pc2->isOperational() === false);
check('Marque et modele affiches', str_contains($pc1->getDescription(), 'Dell Latitude 5440'));
check('Date d\'achat affichee', str_contains($pc1->getDescription(), '15/03/2024'));

$pc1->markAsOutOfService();
echo "Apres markAsOutOfService() : " . $pc1->getDescription() . PHP_EOL;
check('Changement de l\'etat de fonctionnement', $pc1->isOperational() === false);
check('isOperational() retourne un booleen', is_bool($pc1->isOperational()));

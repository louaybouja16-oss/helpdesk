<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Service\TicketReferenceGenerator;
use App\Service\TicketValidator;

echo "=== Activite 5 : classes et methodes finales ===" . PHP_EOL;

$generator = new TicketReferenceGenerator();

$attendus = [
    1     => 'TICKET-00001',
    15    => 'TICKET-00015',
    120   => 'TICKET-00120',
    99999 => 'TICKET-99999',
];

foreach ($attendus as $id => $reference) {
    $resultat = $generator->generate($id);
    echo "   " . $id . " -> " . $resultat . PHP_EOL;
    check('Reference pour ' . $id, $resultat === $reference);
    check('5 chiffres apres le prefixe pour ' . $id, preg_match('/^TICKET-\d{5}$/', $resultat) === 1);
}

checkThrows('Identifiant 0 refuse', fn() => $generator->generate(0), InvalidArgumentException::class);
checkThrows('Identifiant 100000 refuse', fn() => $generator->generate(100000), InvalidArgumentException::class);

check('TicketReferenceGenerator est final', (new ReflectionClass(TicketReferenceGenerator::class))->isFinal());
check('isValidTitle() est une methode final', (new ReflectionMethod(TicketValidator::class, 'isValidTitle'))->isFinal());
check('isValidDescription() n\'est pas final', !(new ReflectionMethod(TicketValidator::class, 'isValidDescription'))->isFinal());

$validator = new TicketValidator();
check('Titre valide accepte', $validator->isValidTitle('Imprimante en panne'));
check('Titre vide refuse', !$validator->isValidTitle('   '));

<?php

require_once __DIR__ . '/../src/EmailValidator.php';
require_once __DIR__ . '/helpers.php';

echo "=== Activite C3 : methode statique ===" . PHP_EOL;

$adresses = [
    'sophie.martin@entreprise.fr' => true,
    'sophie.martin@'              => false,
    ''                            => false,
];

foreach ($adresses as $email => $attendu) {
    $resultat = EmailValidator::isValid($email);
    $affichage = $email === '' ? '(chaine vide)' : $email;

    echo $affichage . ' : ' . ($resultat ? 'adresse valide' : 'adresse invalide') . PHP_EOL;
    check('Resultat coherent pour ' . $affichage, $resultat === $attendu);
}

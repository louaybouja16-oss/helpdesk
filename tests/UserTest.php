<?php

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\Client;
use App\Entity\Technician;
use App\Entity\User;

echo "=== Activite 2 : heritage et classe abstraite ===" . PHP_EOL;

check('1 - la classe User est abstraite', (new ReflectionClass(User::class))->isAbstract());
checkThrows(
    '1 - impossible d\'instancier User directement',
    fn() => (new ReflectionClass(User::class))->newInstance(1, 'Test', 'test@example.com'),
    Error::class
);

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');

check('2 - le client a un nom', $client->getName() === 'Alice Martin');
check('2 - le client a un e-mail', $client->getEmail() === 'alice@example.com');
check('3 - le technicien a un nom', $technician->getName() === 'Karim Dupont');
check('3 - le technicien a un e-mail', $technician->getEmail() === 'karim@example.com');
check('4 - role du client = Client', $client->getRole() === 'Client');
check('5 - role du technicien = Technicien', $technician->getRole() === 'Technicien');
check('6 - specialite du technicien = Reseau', $technician->getSpeciality() === 'Reseau');
check('7 - le client est un User', $client instanceof User);
check('7 - le technicien est un User', $technician instanceof User);
check('getDisplayName() utilise le role', $technician->getDisplayName() === 'Karim Dupont (Technicien)');

checkThrows('E-mail invalide refuse', fn() => new Client(3, 'Bob', 'bob@'), InvalidArgumentException::class);
checkThrows('Specialite inconnue refusee', fn() => new Technician(4, 'Lea', 'lea@example.com', 'Cuisine'), InvalidArgumentException::class);

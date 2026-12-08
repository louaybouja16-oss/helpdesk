<?php

require_once __DIR__ . '/../src/bootstrap.php';

use App\Entity\Client;
use App\Entity\Technician;
use App\Entity\User;

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');

$users = [$client, $technician];

foreach ($users as $user) {
    echo "#" . $user->getId() . " " . $user->getName() . " <" . $user->getEmail() . ">" . PHP_EOL;

    echo "   Role : " . $user->getRole() . PHP_EOL;
    echo "   Affichage : " . $user->getDisplayName() . PHP_EOL;
}

echo PHP_EOL . "Specialite de " . $technician->getName() . " : " . $technician->getSpeciality() . PHP_EOL;

try {
    $reflection = new ReflectionClass(User::class);
    $reflection->newInstance(3, 'Test', 'test@example.com');
} catch (Error $e) {
    echo PHP_EOL . "new User(...) est impossible : " . $e->getMessage() . PHP_EOL;
}

<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/helpers.php';

use App\Entity\Client;
use App\Entity\Ticket;
use App\Entity\TicketStatus;
use App\Repository\InMemoryTicketRepository;

echo '=== Activite 2 : InMemoryTicketRepository ===' . PHP_EOL;

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$repo = new InMemoryTicketRepository();

$t1 = $repo->save(new Ticket(1, 'Ordinateur ne demarre plus', 'Ecran noir.', $user));
check('1-2 - le premier ticket est enregistre et retrouve', $repo->findById(1) === $t1);

$repo->save(new Ticket(2, 'Probleme de connexion reseau', 'Pas de Wi-Fi.', $user));
$repo->save(new Ticket(3, "Installation d'un logiciel", 'Installer VS Code.', $user, null, TicketStatus::IN_PROGRESS));
check('3-4 - findAll() retourne 3 tickets', count($repo->findAll()) === 3);
check('findById(2) retourne "Probleme de connexion reseau"', $repo->findById(2)->getTitle() === 'Probleme de connexion reseau');

check('5 - un identifiant inexistant retourne null', $repo->findById(999) === null);

check('6 - delete(2) retourne true', $repo->delete(2) === true);
check('7 - le ticket 2 n\'apparait plus', $repo->findById(2) === null && count($repo->findAll()) === 2);

check('8 - delete(999) retourne false', $repo->delete(999) === false);

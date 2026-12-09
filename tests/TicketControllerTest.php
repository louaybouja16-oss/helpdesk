<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/helpers.php';

use App\Controller\TicketController;
use App\Entity\Client;
use App\Repository\InMemoryTicketRepository;
use App\Service\TicketService;

echo '=== Activite 4 : TicketController ===' . PHP_EOL;

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

$created = $controller->create('Souris HS', 'La souris ne repond plus.', $client);
check('5 - creation d\'un ticket depuis le controleur', $created['success'] === true && $created['data']['statut'] === 'ouvert');

$list = $controller->index();
check('1-2 - la liste retourne les tickets', $list['success'] === true && count($list['data']) === 1);

check('3 - detail avec un identifiant valide', $controller->show(1)['data']['titre'] === 'Souris HS');

$missing = $controller->show(999);
check('4 - detail avec un identifiant inexistant : erreur lisible', $missing['success'] === false && $missing['error'] === 'Ticket introuvable : identifiant 999.');

check('6 - fermeture d\'un ticket depuis le controleur', $controller->close(1)['data']['statut'] === 'ferme');
check('7 - la regle metier reste appliquee (double fermeture refusee)', $controller->close(1)['success'] === false);
check('un titre vide renvoie une erreur et pas un plantage', $controller->create('', 'x', $client)['success'] === false);

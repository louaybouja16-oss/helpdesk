<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Fake/FakeTicketRepository.php';

use App\Entity\Client;
use App\Entity\Technician;
use App\Entity\Ticket;
use App\Entity\TicketStatus;
use App\Exception\InvalidTicketException;
use App\Exception\TicketNotFoundException;
use App\Repository\ArrayTicketRepository;
use App\Repository\InMemoryTicketRepository;
use App\Service\TicketService;
use Tests\Fake\FakeTicketRepository;

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$tech = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');
$tech2 = new Technician(3, 'Lina Benali', 'lina@example.com', 'Systeme');

function ticketPrepare(int $id, Client $client, TicketStatus $status = TicketStatus::OPEN): Ticket
{
    return new Ticket($id, 'Ticket ' . $id, 'Description', $client, null, $status);
}

echo '=== Activite 3 : regles metier (avec un Fake Repository) ===' . PHP_EOL;

$repo = new FakeTicketRepository();
$service = new TicketService($repo);
$ticket = $service->createTicket('PC en panne', 'Ne demarre plus.', $client);
check('1 - un ticket valide est cree avec le statut ouvert', $ticket->getStatusEnum() === TicketStatus::OPEN);
check('2 - le ticket est enregistre dans le repository', $repo->saveCalls === 1 && $repo->findById($ticket->getId()) === $ticket);
check('le demandeur est bien associe au ticket', $ticket->getCreator() === $client);

checkThrows('3-4 - un titre vide est refuse', fn () => $service->createTicket('   ', 'Description', $client), InvalidTicketException::class);
checkThrows('une description vide est refusee', fn () => $service->createTicket('Titre', '', $client), InvalidTicketException::class);

$service->closeTicket($ticket->getId());
check('5-6 - un ticket ouvert peut etre ferme', $service->getTicket($ticket->getId())->getStatus() === 'ferme');
checkThrows('7-8 - une deuxieme fermeture est refusee', fn () => $service->closeTicket($ticket->getId()), InvalidTicketException::class);

checkThrows('9-10 - un ticket inexistant est signale', fn () => $service->getTicket(999), TicketNotFoundException::class);

$service2 = new TicketService(new FakeTicketRepository(ticketPrepare(5, $client)));
check('consultation d\'un ticket existant', $service2->getTicket(5)->getTitle() === 'Ticket 5');
$service2->deleteTicket(5);
checkThrows('suppression d\'un ticket inexistant signalee', fn () => $service2->deleteTicket(5), TicketNotFoundException::class);

echo PHP_EOL . '=== Activite 7 : exception TicketNotFoundException ===' . PHP_EOL;

try {
    $service->getTicket(999);
    check('une exception est levee', false);
} catch (TicketNotFoundException $e) {
    check('le message contient l\'identifiant : "' . $e->getMessage() . '"', $e->getMessage() === 'Ticket introuvable : identifiant 999.');
}
check('l\'application continue apres une erreur geree', true);

echo PHP_EOL . '=== Activite 8 : enum TicketStatus ===' . PHP_EOL;

$service3 = new TicketService(new FakeTicketRepository(ticketPrepare(1, $client)));
check('1 - statut initial : ouvert', $service3->getTicket(1)->getStatus() === 'ouvert');
check('2 - passage en cours : en_cours', $service3->startTicket(1)->getStatus() === 'en_cours');
check('3-4 - fermeture : ferme', $service3->closeTicket(1)->getStatus() === 'ferme');
check('5 - "open" n\'est pas une valeur de l\'enum', TicketStatus::tryFrom('open') === null);
checkThrows('un statut inconnu est refuse par le ticket', fn () => ticketPrepare(9, $client)->changeStatus('Ouvert'), InvalidArgumentException::class);

echo PHP_EOL . '=== Defi 3 : affectation a un technicien ===' . PHP_EOL;

$service4 = new TicketService(new FakeTicketRepository(ticketPrepare(1, $client)));
check('1-2 - affectation a un technicien enregistree', $service4->assignTicket(1, $tech)->getAssignedTechnician() === $tech);
check('3 - reaffectation a un autre technicien', $service4->assignTicket(1, $tech2)->getAssignedTechnician() === $tech2);
checkThrows('4 - affectation a un client refusee', fn () => $service4->assignTicket(1, $client), InvalidTicketException::class);
checkThrows('5 - affectation d\'un ticket inexistant refusee', fn () => $service4->assignTicket(42, $tech), TicketNotFoundException::class);

echo PHP_EOL . '=== Defi 1 : le meme service avec deux repositories ===' . PHP_EOL;

$repositories = [
    'InMemoryTicketRepository' => new InMemoryTicketRepository(),
    'ArrayTicketRepository'    => new ArrayTicketRepository([ticketPrepare(10, $client)]),
];

foreach ($repositories as $nom => $repository) {
    $s = new TicketService($repository);
    $t = $s->createTicket('Imprimante', 'Bourrage papier.', $client);
    $s->closeTicket($t->getId());

    check($nom . ' : creation et fermeture fonctionnent', $s->getTicket($t->getId())->isClosed());
    checkThrows($nom . ' : double fermeture refusee', fn () => $s->closeTicket($t->getId()), InvalidTicketException::class);
}

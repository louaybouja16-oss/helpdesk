<?php

require_once __DIR__ . '/../src/bootstrap.php';

use App\Contract\AssignableInterface;
use App\Entity\Client;
use App\Entity\Comment;
use App\Entity\Technician;
use App\Entity\Ticket;
use App\Entity\TicketPriority;
use App\Entity\User;
use App\Notification\EmailNotificationChannel;
use App\Notification\InAppNotificationChannel;
use App\Service\NotificationService;
use App\Service\TicketReferenceGenerator;

function assignResource(AssignableInterface $item, User $user): void
{
    $item->assignTo($user);
}

$alice = new Client(1, 'Alice Martin', 'alice@example.com');
$karim = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Reseau');
$ticket = new Ticket(15, 'Connexion impossible', 'Le Wi-Fi refuse la connexion.', $alice);

echo "=== Reference (classe finale) ===" . PHP_EOL;
echo (new TicketReferenceGenerator())->generate($ticket->getId()) . PHP_EOL;

echo PHP_EOL . "=== Priorites (constantes + methodes statiques) ===" . PHP_EOL;
echo implode(', ', TicketPriority::getAll()) . PHP_EOL;
echo "'urgent' valide ? " . (TicketPriority::isValid('urgent') ? 'oui' : 'non') . PHP_EOL;
echo "'critical' valide ? " . (TicketPriority::isValid('critical') ? 'oui' : 'non') . PHP_EOL;

echo PHP_EOL . "=== Notifications (injection de dependance) ===" . PHP_EOL;
$parEmail = new NotificationService(new EmailNotificationChannel());
$dansAppli = new NotificationService(new InAppNotificationChannel());

$parEmail->notify($alice->getEmail(), $ticket->getNotificationMessage());

assignResource($ticket, $karim);
$dansAppli->notify($karim->getName(), 'Le ticket #' . $ticket->getId() . ' vous a ete affecte.');

$ticket->addComment(new Comment(1, $ticket, $karim, 'Je passe dans 10 minutes.'));
$ticket->close();

echo PHP_EOL . "=== Historique du ticket ===" . PHP_EOL;
foreach ($ticket->getHistory()->getEvents() as $event) {
    echo $event->getCreatedAt()->format('H:i:s') . " [" . $event->getType() . "] " . $event->getDescription() . PHP_EOL;
}
echo "Total : " . $ticket->getHistory()->count() . " evenements" . PHP_EOL;

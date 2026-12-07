<?php

require_once __DIR__ . '/../src/HelpdeskConfig.php';
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

echo "=== Activite C2 : constantes de classe ===" . PHP_EOL;

echo "Nom de l'application   : " . HelpdeskConfig::APPLICATION_NAME . PHP_EOL;
echo "Nombre maximal tickets : " . HelpdeskConfig::MAX_TICKETS . PHP_EOL;
echo "Priorite par defaut    : " . HelpdeskConfig::DEFAULT_PRIORITY . PHP_EOL;

$ticket = new Ticket(1, 'Installer un logiciel', 'Installer VS Code sur le poste 5.', HelpdeskConfig::DEFAULT_PRIORITY);
$ticket->display();

check('APPLICATION_NAME = Helpdesk', HelpdeskConfig::APPLICATION_NAME === 'Helpdesk');
check('MAX_TICKETS = 100', HelpdeskConfig::MAX_TICKETS === 100);
check('DEFAULT_PRIORITY = normale', HelpdeskConfig::DEFAULT_PRIORITY === 'normale');
check('Ticket cree avec la priorite par defaut', $ticket->getPriority() === HelpdeskConfig::DEFAULT_PRIORITY);

<?php

require_once __DIR__ . '/Contract/NotifiableInterface.php';
require_once __DIR__ . '/Contract/NotificationChannelInterface.php';

require_once __DIR__ . '/Entity/Priority.php';
require_once __DIR__ . '/Entity/TicketPriority.php';
require_once __DIR__ . '/Entity/User.php';
require_once __DIR__ . '/Entity/Client.php';
require_once __DIR__ . '/Entity/Technician.php';
require_once __DIR__ . '/Contract/AssignableInterface.php';
require_once __DIR__ . '/Entity/TicketEvent.php';
require_once __DIR__ . '/Entity/TicketHistory.php';
require_once __DIR__ . '/Entity/Ticket.php';
require_once __DIR__ . '/Entity/Comment.php';

require_once __DIR__ . '/Notification/EmailNotificationChannel.php';
require_once __DIR__ . '/Notification/InAppNotificationChannel.php';
require_once __DIR__ . '/Notification/SmsNotificationChannel.php';

require_once __DIR__ . '/Service/NotificationService.php';
require_once __DIR__ . '/Service/TicketReferenceGenerator.php';
require_once __DIR__ . '/Service/TicketValidator.php';

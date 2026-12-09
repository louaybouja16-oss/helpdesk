<?php

require_once __DIR__ . '/../autoload.php';

use App\Controller\TicketController;
use App\Entity\Client;
use App\Entity\Technician;
use App\Repository\InMemoryTicketRepository;
use App\Service\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

function etape(string $texte): void
{
    echo PHP_EOL . '=== ' . $texte . ' ===' . PHP_EOL;
}

function afficher(array $resultat): void
{
    if (!$resultat['success']) {
        echo 'ERREUR : ' . $resultat['error'] . PHP_EOL;
        return;
    }

    $data = $resultat['data'];

    if (is_string($data)) {
        echo $data . PHP_EOL;
        return;
    }

    if (array_is_list($data)) {
        foreach ($data as $ticket) {
            echo '#' . $ticket['id'] . ' | ' . $ticket['titre'] . ' | statut : ' . $ticket['statut'] . PHP_EOL;
        }
        return;
    }

    foreach ($data as $cle => $valeur) {
        echo str_pad($cle, 12) . ': ' . ($valeur ?? '-') . PHP_EOL;
    }
}

etape('1. Creation de l\'utilisateur demandeur');
$demandeur = new Client(1, 'Sophie Martin', 'sophie.martin@entreprise.fr');
echo 'Demandeur : ' . $demandeur->getDisplayName() . PHP_EOL;

etape('2. Creation du ticket "Ecran noir au demarrage"');
$premier = $controller->create('Ecran noir au demarrage', "L'ecran reste noir quand on allume le PC.", $demandeur);
afficher($premier);
$idPremier = $premier['data']['id'];

etape('3. Creation du ticket "Probleme de messagerie"');
afficher($controller->create('Probleme de messagerie', "Impossible d'envoyer des e-mails.", $demandeur));

etape('4. Liste des tickets');
afficher($controller->index());

etape('5. Consultation du premier ticket');
afficher($controller->show($idPremier));

etape('6. Fermeture du premier ticket');
afficher($controller->close($idPremier));

etape('7. Liste des tickets apres la fermeture');
afficher($controller->index());

etape('8. Verification : le premier ticket est-il ferme ?');
$statut = $controller->show($idPremier)['data']['statut'];
echo ($statut === 'ferme' ? 'OK : le ticket est ferme.' : 'PROBLEME : statut = ' . $statut) . PHP_EOL;

etape('9-10. Deuxieme fermeture du premier ticket (doit etre refusee)');
afficher($controller->close($idPremier));

etape('Bonus : consultation du ticket 999');
afficher($controller->show(999));

etape('Bonus : creation avec un titre vide');
afficher($controller->create('   ', 'Une description', $demandeur));

etape('Bonus : affectation du ticket 2 a un technicien');
$technicien = new Technician(2, 'Karim Dupont', 'karim.dupont@entreprise.fr', 'Support utilisateur');
afficher($controller->assign(2, $technicien));

etape('Bonus : affectation a un client (doit etre refusee)');
afficher($controller->assign(2, $demandeur));

echo PHP_EOL . 'Fin du scenario.' . PHP_EOL;

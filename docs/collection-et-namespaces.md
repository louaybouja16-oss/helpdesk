# Explications complémentaires

## Activité C4 – Fonctionnement de la collection de tickets

Les tickets sont rangés dans un **tableau PHP** (`$tickets = [ ... ]`). Chaque case du tableau contient un **objet `Ticket`**.

- `foreach ($tickets as $ticket)` parcourt le tableau : à chaque tour, `$ticket` désigne un objet différent.
- `count($tickets)` donne le nombre total de tickets.
- Pour n'afficher que les tickets critiques, on teste `$ticket->getPriority() === 'critique'` dans la boucle.
- Les propriétés étant privées, on passe toujours par les méthodes publiques (`getId()`, `getTitle()`, `getPriority()`).

Le fichier `tests/test-ticket-list.php` teste quatre cas : aucun ticket, un ticket, plusieurs tickets, et plusieurs tickets dont deux critiques.

## Défi A4 – Rôle des namespaces

Un **namespace** (espace de noms) est comme un dossier pour les noms de classes. Il évite les conflits quand deux classes portent le même nom.

Dans ce projet, il existe deux classes `Ticket` :

- `src/Ticket.php` : version du socle obligatoire, sans namespace ;
- `src/Entity/Ticket.php` : version avancée, dans le namespace `App\Entity`.

Grâce au namespace, leur nom complet est différent (`Ticket` et `App\Entity\Ticket`). On importe la bonne version avec :

```php
use App\Entity\Ticket;
require_once __DIR__ . '/../src/Entity/Ticket.php';
```

Remarque : la classe `Priority` (défi A2) a été placée directement dans `src/Entity/Priority.php` avec le même namespace, car elle est utilisée par la version avancée du ticket.

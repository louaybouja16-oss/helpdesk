# Helpdesk – Projet PHP orienté objet (Jours 1 et 2)

## Présentation

Helpdesk est une application interne de gestion des incidents informatiques. Les collaborateurs signalent un problème, un ticket est créé, sa priorité et son état évoluent jusqu'à sa fermeture.

Ce dépôt contient la première brique métier : les classes `Ticket` et `Utilisateur`, avec encapsulation et règles de validation. Aucune base de données ni interface web à ce stade.

## Prérequis

- PHP 8.4 (compatible PHP 8.1 et plus)
- Un terminal
- Git

## Exécuter le projet

```bash
php index.php
```

## Lancer les tests

```bash
php tests/test-ticket.php            # socle obligatoire (T01 à T09)
php tests/test-computer.php          # C1 - types et propriétés
php tests/test-config.php            # C2 - constantes de classe
php tests/test-email-validator.php   # C3 - méthode statique
php tests/test-ticket-list.php       # C4 - collection d'objets
php tests/test-avance.php            # A1 à A4 - défis avancés
```

Chaque vérification affiche `[OK]` ou `[ECHEC]`.

## Fonctionnalités

- Création de tickets (id, titre, description, priorité, état, date de création automatique)
- Affichage d'un ticket avec `display()`
- Modification du titre, de la priorité et de l'état
- Fermeture d'un ticket avec `close()`
- Refus des valeurs invalides (titre vide, priorité ou état inconnu) avec `InvalidArgumentException`
- Propriétés privées accessibles uniquement par des getters
- Gestion des utilisateurs avec validation de l'e-mail
- Exercices complémentaires : `Computer`, `HelpdeskConfig`, `EmailValidator`, liste de tickets
- Défis avancés : date automatique, classe `Priority`, identifiant `readonly`, namespace `App\Entity`

## Jour 2 – Relations, héritage, interfaces et polymorphisme

Les classes du Jour 2 se trouvent dans `src/Entity` et `src/Contract` (namespaces `App\Entity` et `App\Contract`). Elles sont chargées par `src/bootstrap.php`.

### Lancer les démonstrations

```bash
php examples/demo_relations.php      # Activité 1 : ticket, créateur, technicien, commentaires
php examples/demo_inheritance.php    # Activité 2 : User abstraite, Client, Technician
php examples/demo_polymorphism.php   # Activité 3 : NotifiableInterface et polymorphisme
```

### Lancer les tests du Jour 2

```bash
php tests/TicketTest.php         # relations entre objets
php tests/UserTest.php           # héritage et classe abstraite
php tests/NotificationTest.php   # interface et polymorphisme
```

### Fonctionnalités réalisées

- **Relations** : un `Ticket` connaît son créateur (`getCreator()`), peut être affecté à un `Technician` (`assignTo()`, `getAssignedTechnician()`, `unassign()`) et contient une collection de `Comment` (`addComment()`, `getComments()`).
- **Héritage** : `User` est une classe abstraite (id, nom, e-mail, `getDisplayName()`, méthode abstraite `getRole()`). `Client` et `Technician` héritent de `User` et redéfinissent `getRole()`. `Technician` ajoute une spécialité.
- **Interface** : `NotifiableInterface` impose `getNotificationMessage()`. `Ticket` et `Comment` l'implémentent.
- **Polymorphisme** : la fonction `displayNotification(NotifiableInterface $item)` traite un ticket ou un commentaire sans connaître sa classe.

### Choix de conception

- On garde les classes du Jour 1 (`src/Ticket.php`, `src/Utilisateur.php`) pour ne pas casser `index.php`. Le Jour 2 fait évoluer la version `App\Entity\Ticket`.
- Les noms des utilisateurs sont stockés dans une seule propriété `name` (au lieu de `nom` et `prenom`), comme le demande le sujet.
- Un ticket a obligatoirement un créateur, donc `tests/test-avance.php` a été adapté pour lui en donner un.
- Le technicien vaut `null` tant que personne n'est affecté (type `?Technician`).
- Un commentaire référence l'objet `Ticket` auquel il appartient. `addComment()` refuse un commentaire qui appartient à un autre ticket.
- Les spécialités autorisées sont listées dans la constante `Technician::SPECIALITIES`.
- On utilise `check()` au lieu de `assert()`, car `assert()` peut être désactivé dans la configuration PHP.

### Niveaux 2 et 3 (complémentaire et avancé)

```bash
php examples/demo_avance.php           # vue d'ensemble des niveaux 2 et 3
php tests/TicketReferenceTest.php      # Activité 5 : classe final et méthode final
php tests/TicketPriorityTest.php       # Activité 6 : constantes et méthodes statiques
php tests/HistoryTest.php              # Défi 1 : historique des événements
php tests/NotificationChannelTest.php  # Défi 2 : notifications extensibles
php tests/AssignableTest.php           # Défi 3 : AssignableInterface
```

- **Activité 4** : `docs/relations-objets.md` (schéma et justification des relations).
- **Activité 5** : `TicketReferenceGenerator` est une classe `final` (personne ne peut en hériter, donc personne ne peut modifier le format `TICKET-00015`). `TicketValidator::isValidTitle()` est une méthode `final` : une classe enfant peut hériter de `TicketValidator`, mais elle ne peut pas redéfinir cette règle.
- **Activité 6** : `TicketPriority` fournit les constantes `LOW`, `NORMAL`, `HIGH` et `URGENT`, plus les méthodes statiques `getAll()` et `isValid()`, utilisables sans créer d'objet.
- **Défi 1** : `TicketEvent` (date en `DateTimeImmutable`) et `TicketHistory`. Chaque ticket enregistre automatiquement sa création, ses affectations, ses commentaires et ses changements de statut (`getHistory()`).
- **Défi 2** : `NotificationChannelInterface`, avec les canaux `EmailNotificationChannel`, `InAppNotificationChannel` et `SmsNotificationChannel` (le troisième canal fictif). `NotificationService` reçoit le canal par son constructeur (injection de dépendance) et ne dépend que de l'interface.
- **Défi 3** : `AssignableInterface` (`assignTo(User)`, `getAssignee()`), implémentée par `Ticket`. Comme le contrat accepte un `User`, `Ticket::assignTo()` vérifie que c'est bien un `Technician` et refuse un `Client`.

## Arborescence

```
helpdesk/
├── src/
│   ├── Ticket.php
│   ├── Utilisateur.php
│   ├── Computer.php
│   ├── HelpdeskConfig.php
│   ├── EmailValidator.php
│   ├── bootstrap.php
│   ├── Contract/
│   │   ├── NotifiableInterface.php
│   │   ├── NotificationChannelInterface.php
│   │   └── AssignableInterface.php
│   ├── Entity/
│   │   ├── User.php, Client.php, Technician.php
│   │   ├── Ticket.php, Comment.php
│   │   ├── TicketEvent.php, TicketHistory.php
│   │   └── Priority.php, TicketPriority.php
│   ├── Notification/
│   │   ├── EmailNotificationChannel.php
│   │   ├── InAppNotificationChannel.php
│   │   └── SmsNotificationChannel.php
│   └── Service/
│       ├── NotificationService.php
│       ├── TicketReferenceGenerator.php
│       └── TicketValidator.php
├── examples/
│   ├── demo_relations.php
│   ├── demo_inheritance.php
│   ├── demo_polymorphism.php
│   └── demo_avance.php
├── tests/
├── docs/
│   ├── modelisation.md
│   ├── bilan-j1.md
│   ├── collection-et-namespaces.md
│   ├── bilan-jour-2.md
│   └── relations-objets.md
├── index.php
└── README.md
```

## Difficultés rencontrées

- Une propriété privée ne peut plus être lue directement : il faut passer par des getters.
- Un titre composé uniquement d'espaces semble rempli : `trim()` est nécessaire pour le refuser.
- Avec deux classes `Ticket`, le namespace `App\Entity` est indispensable pour éviter le conflit de noms.

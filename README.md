# Helpdesk – Projet PHP orienté objet (Jour 1)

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

## Arborescence

```
helpdesk/
├── src/
│   ├── Ticket.php
│   ├── Utilisateur.php
│   ├── Computer.php
│   ├── HelpdeskConfig.php
│   ├── EmailValidator.php
│   └── Entity/
│       ├── Ticket.php
│       └── Priority.php
├── tests/
├── docs/
│   ├── modelisation.md
│   ├── bilan-j1.md
│   └── collection-et-namespaces.md
├── index.php
└── README.md
```

## Difficultés rencontrées

- Une propriété privée ne peut plus être lue directement : il faut passer par des getters.
- Un titre composé uniquement d'espaces semble rempli : `trim()` est nécessaire pour le refuser.
- Avec deux classes `Ticket`, le namespace `App\Entity` est indispensable pour éviter le conflit de noms.

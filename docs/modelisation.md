# Modélisation métier – Helpdesk (Jour 1)

## Objets métier identifiés

À partir du contexte, deux éléments représentent des objets métier :

- **Ticket** : la demande d'intervention informatique.
- **Utilisateur** : le collaborateur qui signale le problème.

Les autres éléments du contexte (priorité, état, date) sont des **informations** d'un ticket, pas des objets à part entière à ce stade.

## Tableau de modélisation

| Objet | Propriétés (données) | Comportements (méthodes) |
|---|---|---|
| **Ticket** | `id` (int), `title` (string), `description` (string), `priority` (string), `status` (string), `createdAt` (DateTimeImmutable) | `display()` afficher le ticket, `changeTitle()` modifier le titre, `changePriority()` changer la priorité, `changeStatus()` changer l'état, `close()` fermer le ticket |
| **Utilisateur** | `id` (int), `nom` (string), `prenom` (string), `email` (string) | `display()` afficher les informations, `getNomComplet()` obtenir prénom + nom, `changeEmail()` modifier l'e-mail |

## Règles métier

- Priorités autorisées : `basse`, `normale`, `haute`, `critique`.
- États autorisés : `ouvert`, `en_cours`, `ferme`.
- Un titre ne peut pas être vide ni composé uniquement d'espaces.
- L'adresse e-mail d'un utilisateur doit avoir un format valide.

## Distinction données / comportements

- Les **propriétés** décrivent l'état d'un objet à un instant donné (ce qu'il *est*).
- Les **méthodes** décrivent ce que l'on peut faire avec l'objet (ce qu'il *fait*).
- Les informations d'un ticket (titre, priorité…) ne sont jamais stockées dans l'utilisateur, et inversement.

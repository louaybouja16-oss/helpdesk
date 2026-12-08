# Relations entre les objets du Helpdesk

## Rappel : quelle relation choisir ?

| Question | Relation | En PHP |
|---|---|---|
| A **est un** B ? | Héritage | `class A extends B` |
| A **connaît / utilise** B ? | Association | une propriété de type `B` |
| A **contient et gère** des B ? | Composition | une collection de `B` gérée par A |

## Les 5 situations

| # | Situation | Classes | Relation | Pourquoi |
|---|---|---|---|---|
| 1 | Un ticket est créé par un utilisateur | `Ticket` → `User` | **Association** | Le ticket *connaît* son créateur, mais un utilisateur existe sans ticket. Un ticket **n'est pas** un utilisateur, donc pas d'héritage. |
| 2 | Un ticket peut être affecté à un technicien | `Ticket` → `Technician` | **Association optionnelle** (`?Technician`) | Le technicien existe indépendamment et peut changer (`assignTo()`, `unassign()`). Elle vaut `null` tant que personne n'est affecté. |
| 3 | Un ticket contient plusieurs commentaires | `Ticket` ◆→ `Comment` (0..*) | **Composition** | Le ticket gère sa collection de commentaires (`addComment()`). Un commentaire n'a pas de sens sans son ticket. |
| 4 | Un technicien est un utilisateur spécialisé | `Technician` ▷ `User` | **Héritage** | Un technicien **est un** utilisateur : il a un id, un nom et un e-mail, plus une spécialité. |
| 5 | Un commentaire est associé à un ticket | `Comment` → `Ticket` | **Association** (retour de la composition) | Le commentaire garde une référence vers son ticket, pour retrouver son numéro dans la notification. `addComment()` vérifie que le commentaire appartient bien à ce ticket. |

## Schéma simplifié

```
                 ┌──────────────────┐
                 │  User (abstract) │
                 │ id, name, email  │
                 │ getRole()        │
                 └────────▲─────────┘
                héritage  │  héritage
            ┌─────────────┴─────────────┐
     ┌──────┴──────┐            ┌───────┴───────┐
     │   Client    │            │  Technician   │
     │             │            │  speciality   │
     └──────▲──────┘            └───────▲───────┘
            │ creator (1)               │ technician (0..1)
            │                           │
         ┌──┴───────────────────────────┴──┐
         │             Ticket              │
         │ implements NotifiableInterface, │
         │            AssignableInterface  │
         └───────────────┬─────────────────┘
                         ◆ comments (0..*)
                  ┌──────┴──────┐
                  │   Comment   │──► author (User)
                  │ implements  │
                  │ Notifiable  │
                  └─────────────┘
```

## Pourquoi Technician hérite de User, mais pas Ticket ?

- `Technician` **est un** `User` : il partage toutes ses propriétés et peut être utilisé partout où on attend un `User`.
- `Ticket` **n'est pas** un `User` : il *a* un créateur. Le faire hériter de `User` lui donnerait un e-mail et un rôle, ce qui n'a aucun sens métier.

## Association ou composition pour les commentaires ?

Les commentaires relèvent de la **composition** : c'est le ticket qui possède et gère leur collection, et un commentaire n'existe que dans le cadre de son ticket. Le créateur et le technicien relèvent de l'**association** : ils existent indépendamment du ticket et peuvent être liés à plusieurs tickets.

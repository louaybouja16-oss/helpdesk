# Bilan du Jour 1 – Questions de recul

**1. Quelle est la différence entre une classe et un objet ?**
Une classe est un modèle (un plan) qui décrit les propriétés et les méthodes. Un objet est un exemplaire concret créé à partir de ce modèle avec `new`. `Ticket` est la classe ; le ticket n°1 « Ordinateur ne démarre plus » est un objet.

**2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?**
Parce que la classe ne contient que la structure. Chaque `new Ticket(...)` réserve un nouvel espace en mémoire avec ses propres valeurs : modifier un ticket ne modifie pas les autres.

**3. Quel est le rôle du constructeur ?**
`__construct()` est appelé automatiquement au moment du `new`. Il initialise les propriétés pour que l'objet soit dans un état valide dès sa création (ici, il contrôle aussi le titre, la priorité et l'état).

**4. À quoi servent les propriétés ?**
Elles stockent les données de l'objet (son état) : titre, description, priorité, etc.

**5. Quelle est la différence entre une propriété et une méthode ?**
Une propriété est une donnée (une variable rattachée à l'objet). Une méthode est une action (une fonction rattachée à l'objet) qui peut lire ou modifier ces données via `$this`.

**6. Pourquoi utilise-t-on des propriétés privées ?**
Pour empêcher le code extérieur de les modifier directement (par exemple `$ticket->priority = "n'importe quoi"`). C'est l'encapsulation : l'objet garde le contrôle de ses données.

**7. Quel est le rôle d'une méthode publique ?**
C'est la porte d'entrée vers l'objet : elle permet au reste du programme de lire (`getTitle()`) ou de modifier (`changePriority()`) les données de façon contrôlée.

**8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?**
Pour garantir que l'objet ne contient jamais de valeur incohérente (titre vide, priorité inconnue). Une valeur invalide déclenche une `InvalidArgumentException` et n'est pas enregistrée.

**9. Quelle différence existe entre une méthode d'instance et une méthode statique ?**
Une méthode d'instance agit sur un objet précis (`$ticket->close()`) et utilise `$this`. Une méthode statique appartient à la classe, s'appelle avec `::` (`EmailValidator::isValid()`) et n'a pas besoin d'objet ni de `$this`.

**10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?**
Pour séparer les responsabilités : `Ticket.php` définit le modèle, `index.php` l'utilise. La classe peut ainsi être réutilisée dans plusieurs fichiers (tests, scénario, futures pages web) sans copier le code, et le projet reste lisible et maintenable.

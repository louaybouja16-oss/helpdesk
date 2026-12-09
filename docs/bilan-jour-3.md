# Bilan – Jour 3

**1. Quelle est la différence entre une entité et un repository ?**
L'entité représente un objet métier avec ses données (un ticket : titre, statut, créateur). Le repository sert seulement à enregistrer, retrouver et supprimer les entités. Il ne décide rien.

**2. Pourquoi le service ne doit-il pas contenir de SQL ?**
Le service applique les règles métier. S'il contenait du SQL, il dépendrait de la base de données. Avec le repository, on pourra passer de la mémoire à MySQL au Jour 4 sans modifier le service.

**3. Quel est le rôle du contrôleur ?**
Il reçoit une demande, appelle la bonne méthode du service et retourne un résultat ou un message d'erreur. Il ne contient pas de règle métier.

**4. Pourquoi le service dépend-il d'une interface ?**
Pour pouvoir utiliser n'importe quel repository qui respecte le contrat : en mémoire, tableau, MySQL, ou un faux repository pour les tests.

**5. Quel avantage apporte l'injection de dépendances ?**
Une classe ne crée pas elle-même ce dont elle a besoin : on le lui donne dans le constructeur. On peut donc changer d'implémentation facilement et tester une classe toute seule.

**6. Quelle difficulté avez-vous rencontrée aujourd'hui ?**
À compléter.

**7. Quelle amélioration proposeriez-vous pour la prochaine version du Helpdesk ?**
À compléter.

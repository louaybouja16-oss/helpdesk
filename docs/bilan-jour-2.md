# Bilan du Jour 2

**1. Pourquoi un ticket ne doit-il pas hériter de User ?**
Un ticket n'est pas un utilisateur. L'héritage correspond à une relation « est un ». Entre un ticket et un utilisateur, la relation est « est créé par » : c'est une association, donc le ticket garde une référence vers un objet `User`.

**2. Quel est l'intérêt de rendre User abstraite ?**
Dans l'application, il n'existe pas d'utilisateur « générique » : chaque utilisateur est soit un client, soit un technicien. La classe abstraite regroupe ce qui est commun (id, nom, e-mail), empêche de faire `new User()` et oblige chaque classe enfant à définir `getRole()`.

**3. Quelle différence entre une classe abstraite et une interface ?**
Une classe abstraite peut contenir du code et des propriétés, mais une classe ne peut hériter que d'une seule classe. Une interface est seulement un contrat (une liste de méthodes à écrire), et une classe peut en implémenter plusieurs.

**4. Pourquoi utiliser une interface pour les notifications ?**
Parce que des objets très différents (un ticket, un commentaire…) doivent pouvoir produire un message. L'interface garantit qu'ils possèdent tous `getNotificationMessage()`, sans qu'ils aient besoin d'un parent commun.

**5. Quel est l'intérêt du polymorphisme dans une application qui évolue ?**
On peut ajouter une nouvelle classe notifiable sans modifier la fonction `displayNotification()`. Le code existant continue de marcher avec les nouveaux objets.

**6. Pourquoi un service doit-il dépendre d'une interface plutôt que d'une classe concrète ?**
Pour pouvoir remplacer l'implémentation (e-mail, SMS, notification interne…) sans toucher au service. Le code est plus souple et plus facile à tester.

**7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?**
Quand la relation est « possède un » ou « utilise un » plutôt que « est un ». Par exemple, un ticket possède des commentaires et a un créateur : ce sont des relations entre objets. En revanche, un technicien *est* un utilisateur : là, on utilise l'héritage.

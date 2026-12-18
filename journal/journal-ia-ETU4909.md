# Journal IA : ETU4909

- **Nom et prénom** : Randrianimanana Fanilo Marinah
- **Numéro d'étudiant** : ETU4909


## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Configurer Git, créer le dépôt public, pousser le projet sans `vendor/` ni la base, inviter mon binôme | **Gardée.** Commandes conformes à `AIDE-GIT.md`. | `git status` avant le commit (ni `vendor/` ni `cantine.db`), push réussi, fichiers visibles sur GitHub | 1c2fbf1 |
| 2 | 2026-12-18 | Claude | Récupérer `vendor/` sans Composer installé | **Gardée.** `composer.phar` et `php composer.phar install`, avec `composer.phar` exclu via `.git/info/exclude`. | Le site s'affiche en local, `git status` ne montre ni `vendor/` ni `composer.phar` | 1c2fbf1 |
| 3 | 2026-12-18 | Claude | Écrire T1 (route `POST /reserver`) | **Modifiée.** La première version mettait tout dans `index.php`. J'ai demandé de séparer en `routes.php`, contrôleur et modèles, puis de garder l'`index.php` du professeur avec une seule ligne ajoutée. | Noms des champs comparés avec `views/accueil.php`, autoload PSR-4 confirmé dans `composer.json`, test dans le navigateur avec N1-09 et N1-17 : bandeau vert « Réservation n° ... enregistrée », la ligne apparaît dans la liste avec montant 0 Ar et statut confirmee | 2c0783f |
| 4 | 2026-12-18 | Claude | Écrire R1 et R2 (T2) dans un fichier à part appelé par le contrôleur | **Modifiée.** J'ai demandé de renommer la classe `ReservationValidator` en `ReservationValidation`. Le reste est gardé : `trim`, couverts en chiffres seulement, menu vérifié dans la table `menus`, date reformatée et comparée au texte saisi pour refuser le 2026-02-30. | Test dans le navigateur de N1-01 à N1-14 : bandeaux R1/R2 conformes pour les refus, N1-09 et N1-14 acceptés et visibles dans la liste (0 Ar, confirmee) | e44d365 |
## Bilan personnel



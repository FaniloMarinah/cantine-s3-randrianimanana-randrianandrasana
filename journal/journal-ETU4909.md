# Journal de travail : ETU4909

- **Nom et prénom** : Randrianimanana Fanilo Marinah
- **Numéro d'étudiant** : ETU4909
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/FaniloMarinah/cantine-s3-randrianimanana-randrianandrasana.git
- **Binôme** : Randrianandrasana Antsaniaina Priscilla (ETU4664)


## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | 1c2fbf1 | Page d'accueil affichée | À compléter quand B aura cloné le dépôt |
| 2026-12-18 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de résultat. Code séparé en `routes.php`, contrôleur et modèles ; `index.php` du professeur conservé avec une ligne ajoutée. | 2c0783f | <N1-09, N1-17 si vérifiés> | À compléter : relecture par B |
| 2026-12-18 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée), dans `src/Validation/ReservationValidation.php`, appelées par le contrôleur | e44d365 | N1-01 à N1-14 : refusés avec le bon numéro de règle (R1 ou R2) pour les 12 cas de refus, acceptés pour N1-09 et N1-14 | À compléter : relecture par B |

## Difficultés rencontrées

- Composer ne s'installait pas : contourné avec `composer.phar` et `php -S localhost:8000 -t public`.
- Séparer le code sans modifier la structure donnée par le professeur : une seule ligne ajoutée dans `index.php`, à l'endroit prévu pour nos routes.

## Apprentissages


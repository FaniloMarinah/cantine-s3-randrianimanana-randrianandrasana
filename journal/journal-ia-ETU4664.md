# Journal IA : ETU4909

- **Nom et prénom** : Randrianandrasana Antsaniaina Priscilla 
- **Numéro d'étudiant** : ETU4664

## Usages de l'IA
| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Gemini | Identifier les cas de test correspondant aux règles R3 et R4 dans le tableau N1-01 à N1-24 | **Gardée.** Répartition claire : N1-15 à N1-17 pour R3 et N1-18 à N1-24 pour R4. | Vérifié manuellement face aux règles R3 (délai >= 2 jours) et R4 (<= 120 couverts/jour) et aux dates du tableau | *(à compléter)* |
| 2 | 2026-12-18 | Gemini | Implémenter les contrôles R3 et R4 (`verifierDelaiEtDisponibilite`) dans `Reservation` et les appeler dans `ReservationController` | **Modifiée.** Adaptation aux noms/variables du contrôleur (`$dateJour`, `$saisie[...]`) et ajout d'un `try / catch` temporaire pour diagnostiquer l'erreur 500. | Test de `POST /reserver` ; détection puis correction de `$date_jour` indéfini, de l'orthographe de la méthode et des `use` (`DateTimeImmutable`, `DatePeriod`, `DateInterval`) | *(à compléter)* |
| 3 | 2026-12-18 | Gemini | Diagnostiquer l'erreur `500 Internal Server Error` sur `POST /reserver` sans message dans le terminal ou le navigateur | **Gardée.** L'ajout temporaire d'un `try / catch (\Throwable $e)` dans `reserver()` a permis d'afficher la trace exacte (`Undefined variable $date_jour`, puis `Class "App\Models\DateTimeImmutable" not found`). | Requête `POST /reserver` rejouée après chaque correction jusqu'à résolution des exceptions | *(à compléter)* |
## Bilan personnel


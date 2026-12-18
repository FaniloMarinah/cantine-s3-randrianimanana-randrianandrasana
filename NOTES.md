# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU4909 |FaniloMarinah |
| Étudiant B | | ETU4664 |prisantsa11-alt |

Adresse du dépôt public : https://github.com/FaniloMarinah/cantine-s3-randrianimanana-randrianandrasana.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions
- `public/index.php` reste celui du professeur : une seule ligne ajoutée (`require` de `src/routes.php`) pour ne pas l'encombrer.
- Les routes que nous ajoutons sont dans `src/routes.php`.
- La route `POST /reserver` est dans `src/Controllers/ReservationController.php`.
- Les requêtes SQL sont dans les modèles `src/Models/Reservation.php` et `src/Models/Menu.php`, avec des requêtes préparées.
- R1 et R2 sont dans `src/Validation/ReservationValidation.php` (méthodes `r1` et `r2`). Elles renvoient `null` si tout est correct, sinon le message d'erreur qui commence par le numéro de la règle.
- Le contrôleur les appelle avant l'enregistrement, avec `??=` : le premier refus s'affiche seul et rien n'est enregistré.
- Les couverts sont vérifiés comme du texte fait de chiffres seulement (refus de « abc » et « 12,5 »), puis comparés à 1 et 50.
- Une date inexistante comme le 2026-02-30 est refusée : on reformate la date obtenue et on la compare au texte saisi.

---

## Réponses aux questions de réflexion

### Niveau 1

1. 
2. 
3. 

### Niveau 2

1. 
2. 
3. 

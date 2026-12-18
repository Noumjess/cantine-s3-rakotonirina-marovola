# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| RAKOTONIRINA Jessica | | ETU 4703 | NoumJess |
| Étudiant B | | ETU | |

Adresse du dépôt public : https://github.com/Noumjess/cantine-s3-rakotonirina-marovola.git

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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (type="number", type="date", min, max) ne sont pas fiables côté serveur.
2. Cette règle est appliquée dans la requête SQL de valide::verifierR4, avec la condition statut = 'confirmee'
3. On vérifie les règles dans un ordre fixe (R1, R2, R3, R4) parce que les règles suivantes ont besoin que les précédentes soient correctes. Par exemple, R3 et R4 calculent avec des dates et des couverts : si on n'a pas vérifié avant que ce sont de vraies dates et un vrai nombre, le calcul serait faux. L'ordre fixe permet aussi d'afficher un seul message à la fois, toujours le même pour une même saisie, ce qui facilite les tests.

Exemple : client « Rakoto », menu classique, couverts « 60 », début le « 2026-03-03 », date du jour 2026-03-02. Cette saisie viole R1 (60 couverts, le maximum est 50) et R3 (début demain, il faut au moins 2 jours). Le site affiche « R1 : ... » car R1 est vérifiée avant R3. R3 n'apparaît qu'après avoir corrigé les couverts.

### Niveau 2

1. 
2. 
3. 

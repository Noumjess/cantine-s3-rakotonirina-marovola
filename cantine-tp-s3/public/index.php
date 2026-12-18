<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\valide;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});
Flight::route('POST /reserver' , function(){
    $client = trim((string) Flight::request()->data->client);
    $menu = (string) Flight::request()->data->menu;
    $couverts = (string) Flight::request()->data->couverts;
    $date_debut = (string) Flight::request()->data->date_debut;
    $date_fin = (string) Flight::request()->data->date_fin;
    $date_jour = (string) Flight::request()->data->date_jour;

    $pdo = Database::connexion();
    $menutable = $pdo->query('SELECT code FROM menus')->fetchAll(\PDO::FETCH_COLUMN);
    
    // appeler la fonction pour la verification 
    $erreur = valide::verifierR1($client , $couverts , $menu , $menutable) 
                ??valide::verifierR2($date_debut, $date_fin)
                ??valide::verifierR3($date_jour , $date_fin)
                ??valide::verifierR4($pdo, $date_debut, $date_fin, (int) $couverts);
    // redirection 
    if ($erreur !== null) {
        Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'saisie'       => [
                'client'     => $client,
                'menu'       => $menu,
                'couverts'   => $couverts,
                'date_debut' => $date_debut,
                'date_fin'   => $date_fin,
            ],
            'dateJour'     => $date_jour,
            'message'      => $erreur,
            'type'         => 'erreur',
        ]);
        return;
    }
    
   

});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $dateJour = trim((string) Flight::request()->data->date_jour); // vérifiez le nom du champ

    $requete = $pdo->prepare('SELECT id, montant, date_debut, statut FROM reservations WHERE id = :id');
    $requete->execute([':id' => $id]);
    $reservation = $requete->fetch(PDO::FETCH_ASSOC);

    $erreur = null;
    $pourcentage = null;
    if ($reservation === false) {
        $erreur = 'R8 : cette réservation n’existe pas.';
    } elseif ($reservation['statut'] === 'annulee') {
        $erreur = 'R8 : cette réservation est déjà annulée.';
    } else {
        $pourcentage = pourcentageRemboursement(ecartEnJours($dateJour, $reservation['date_debut']));
        if ($pourcentage === null) {
            $erreur = 'R8 : cette réservation a déjà commencé.';
        }
    }

    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => [],
            'dateJour' => $dateJour,
        ]);
        return;
    }

    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
    $maj = $pdo->prepare(
        "UPDATE reservations SET statut = 'annulee', date_annulation = :jour, remboursement = :remb WHERE id = :id"
    );
    $maj->execute([':jour' => $dateJour, ':remb' => $remboursement, ':id' => $id]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Annulation acceptée, remboursement de ' . $remboursement . ' Ar.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});



Flight::start();

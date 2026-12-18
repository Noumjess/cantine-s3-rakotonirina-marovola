<?php
declare(strict_types=1);
namespace App;


final class valide
{
    public static function verifierR1(string $client , string $couvert , string $menu , array $menutable): ?string
    {
        if ($client == "" || mb_strlen($client) > 40) {
            return "R1 : Le nom du client ne doit pas etre vide et contient au plus 40 caracteres";
        }
        else if (!ctype_digit($couvert) || (int) $couvert < 1 || (int) $couvert > 50) {
            return "Refuse - R1";
        }
        else if (!in_array($menu , $menutable , true)) {
            return "refuse- R1";
        }
        //else{
        //    return "accepte";
        //}
        return null;
    }

    public static function verifierR2 (string $dateDebut , string $dateFin): ?string
    {
        $debut = \DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $fin   = \DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        // Format AAAA-MM-JJ et date qui existe vraiment (2026-02-30 refusée)
        if ($debut === false || $debut->format('Y-m-d') !== $dateDebut
            || $fin === false || $fin->format('Y-m-d') !== $dateFin) {
            return "R2 : les dates doivent être au format AAAA-MM-JJ et exister.";
        }

        // Fin pas avant début
        if ($fin < $debut) {
            return "R2 : la date de fin ne peut pas être avant la date de début.";
        }

        // Durée max 5 jours, premier et dernier compris
        $nbJours = $debut->diff($fin)->days + 1;
        if ($nbJours > 5) {
            return "R2 : la durée ne peut pas dépasser 5 jours.";
        }
        //else{
        //    return "accepte";
        //}

        return null;
    }

    public static function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        $jour  = \DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
        $debut = new \DateTimeImmutable($dateDebut); // déjà validée par R2

        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {
            return "R3 : la date du jour est invalide (format AAAA-MM-JJ).";
        }

        // %r donne le signe : négatif si le début est avant la date du jour
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart < 2) {
            return "R3 : la réservation doit commencer au moins 2 jours après la date du jour.";
        }

        return null;
    }
    public static function verifierR4(\PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
{
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0)
         FROM reservations
         WHERE statut = 'confirmee'
           AND date_debut <= :jour
           AND date_fin >= :jour"
    );

    $debut = new \DateTimeImmutable($dateDebut); // déjà validée par R2
    $fin   = new \DateTimeImmutable($dateFin);

    // Un seul jour en dépassement suffit pour refuser toute la demande
    for ($jour = $debut; $jour <= $fin; $jour = $jour->modify('+1 day')) {
        $texte = $jour->format('Y-m-d');
        $stmt->execute([':jour' => $texte]);
        $dejaReserves = (int) $stmt->fetchColumn();

        if ($dejaReserves + $couverts > 120) {
            return "R4 : plus assez de places le $texte ($dejaReserves déjà réservés, 120 au maximum par jour).";
        }
    }

    return null;
}
}
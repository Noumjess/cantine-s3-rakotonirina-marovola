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
        else{
            return "accepte";
        }

        return null;
    }
}
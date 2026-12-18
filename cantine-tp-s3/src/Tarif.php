<?php
declare(strict_types=1);

const ECART_EXPRESS_MAX = 4;     // écart de 2 à 4 jours : majoration (R3 refuse déjà moins de 2)
const SEUIL_GRAND_GROUPE = 100;  // repas à partir desquels on fait la remise
const POURCENT_AJUSTEMENT = 10;

/** Nombre de jours entre deux dates AAAA-MM-JJ (négatif si $jusqua est avant $depuis). */
function ecartEnJours(string $depuis, string $jusqua): int
{
    $difference = (new DateTimeImmutable($depuis))->diff(new DateTimeImmutable($jusqua));
    return (int) $difference->format('%r%a');
}

function calculerMontant(int $prixCouvert, int $couverts, int $nbJours, int $ecart): int
{
    $repas = $couverts * $nbJours;
    $montant = $repas * $prixCouvert;                                  // R5 : base

    if ($ecart <= ECART_EXPRESS_MAX) {                                 // R5 : majoration express
        $montant += intdiv($montant * POURCENT_AJUSTEMENT, 100);
    }
    if ($repas >= SEUIL_GRAND_GROUPE) {                                // R6 : remise grand groupe
        $montant -= intdiv($montant * POURCENT_AJUSTEMENT, 100);
    }
    return intdiv($montant + 99, 100) * 100;                           // R7 : centaine supérieure
}
<?php
declare(strict_types=1);

require_once __DIR__ . '/prix.php';

/** Pourcentage remboursé, ou null si la réservation a déjà commencé. */
function pourcentageRemboursement(int $ecart): ?int
{
    if ($ecart < 0)  { return null; }
    if ($ecart >= 7) { return 100; }
    if ($ecart >= 3) { return 50; }
    return 0;
}
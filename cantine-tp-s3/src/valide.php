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
        else{
            return "accepte";
        }
        return null;
    }
}
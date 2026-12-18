<?php
declare(strict_types=1);
namespace App;


final class valide
{
    public static function verifierR1(string $client): ?string
    {
        if ($client == "" || mb_strlen($client) > 40) {
            return "R1 : Le nom du client ne doit pas etre vide et contient au plus 40 caracteres";
        }
        return null;
    }
}
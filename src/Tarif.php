<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    /** Retourne le coefficient saisonnier d'une nuit selon R5. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5);

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    /** Indique si une nuit appartient à la haute saison selon R5. */
    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === 150;
    }
}

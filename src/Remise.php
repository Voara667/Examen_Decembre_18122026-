<?php
declare(strict_types=1);

namespace Bungalows;

final class Remise
{
    private const SEUIL_REMISE_10 = 7;
    private const POURCENTAGE_REMISE_10 = 10;
    private const SEUIL_REMISE_15 = 14;
    private const POURCENTAGE_REMISE_15 = 15;

    /** Retourne le pourcentage de remise de longue durée selon R8. */
    public static function pourcentageDuree(int $nbNuits): int
    {
        if ($nbNuits >= self::SEUIL_REMISE_15) {
            return self::POURCENTAGE_REMISE_15;
        }
        if ($nbNuits >= self::SEUIL_REMISE_10) {
            return self::POURCENTAGE_REMISE_10;
        }

        return 0;
    }

    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}

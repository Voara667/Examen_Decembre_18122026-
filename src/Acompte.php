<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    private const POURCENTAGE = 30;
    private const DIVISEUR_POURCENTAGE = 100;
    private const ARRONDI_MILLIER = 1000;
    private const MOITIE_MILLIER_EN_CENTIEMES = 99999;
    private const SEUIL_JOURS = 7;

    /** Calcule l'acompte selon R12, ou exige le net si l'arrivée est proche. */
    public static function calculer(int $net, string $arrivee, string $aujourdhui): int
    {
        if (Dates::ecartJours($aujourdhui, $arrivee) < self::SEUIL_JOURS) {
            return $net;
        }

        $acompte = intdiv(
            $net * self::POURCENTAGE + self::MOITIE_MILLIER_EN_CENTIEMES,
            self::DIVISEUR_POURCENTAGE * self::ARRONDI_MILLIER
        ) * self::ARRONDI_MILLIER;

        return min($acompte, $net);
    }
}

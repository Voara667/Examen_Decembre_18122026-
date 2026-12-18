<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /** Contrôle les dates de la demande selon R1. */
    public static function controlerDates(string $arrivee, string $depart, string $aujourdhui): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['date invalide'];
        }

        $refus = [];
        if ($arrivee < $aujourdhui) {
            $refus[] = 'arrivée dans le passé';
        }
        if ($dateDepart <= $dateArrivee) {
            $refus[] = "départ pas après l'arrivée";
        }

        return $refus;
    }
}

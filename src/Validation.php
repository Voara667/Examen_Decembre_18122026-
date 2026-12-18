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

    /** Refuse un séjour plus court que le minimum requis selon R7. */
    public static function controlerSejourMinimal(string $arrivee, string $depart): array
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        $minimum = Tarif::sejourMinimal($arrivee, $depart);

        if ($nuits < $minimum) {
            return ['Séjour minimal : ' . $minimum . ' nuits'];
        }

        return [];
    }

    /** Contrôle la durée, les adultes et la capacité du bungalow (R3 et R4). */
    public static function controler(array $demande, ?array $bungalow, string $aujourdhui): array
    {
        if ($bungalow === null) {
            return ['bungalow inexistant'];
        }

        $arrivee = (string) $demande['arrivee'];
        $depart = (string) $demande['depart'];
        $refusDates = self::controlerDates($arrivee, $depart, $aujourdhui);
        if ($refusDates !== []) {
            return $refusDates;
        }

        $refus = [];
        if (Dates::ecartJours($arrivee, $depart) > 30) {
            $refus[] = 'plus de 30 nuits';
        }

        $adultes = (int) $demande['adultes'];
        $enfants = (int) $demande['enfants'];
        if ($adultes < 1) {
            $refus[] = 'au moins un adulte';
        }

        $placesEnfants = intdiv($enfants + 1, 2);
        $placesDemandees = $adultes + $placesEnfants;
        $capacite = (int) $bungalow['capacite'];
        if ($placesDemandees > $capacite) {
            $refus[] = 'capacité (' . $adultes . ' + ' . $placesEnfants . ' = '
                . $placesDemandees . ' places pour ' . $capacite . ')';
        }

        return $refus;
    }
}

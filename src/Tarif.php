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

    /** Calcule le prix d'une nuit avec la saison et la majoration de week-end (R6). */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $saison = self::coefficientSaison($nuit);
        $jourSemaine = (int) Dates::lire($nuit)->format('N');
        $weekend = $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;

        return intdiv($prixBase * $saison * $weekend + 5000, 10000);
    }

    /** Retourne les nuits du séjour avec leur prix, sans inclure le jour du départ. */
    public static function nuitsTarifees(int $prixBase, string $arrivee, string $depart): array
    {
        $nuitsTarifees = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $nuitsTarifees[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }

        return $nuitsTarifees;
    }

    /** Retourne le nombre minimal de nuits selon les nuits du séjour (R7). */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }

        return $minimum;
    }
}

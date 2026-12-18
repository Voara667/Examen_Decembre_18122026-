<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /** Calcule le détail et le montant complet du séjour selon R5 à R12. */
    public static function calculer(PDO $db, array $demande, array $bungalow, string $aujourdhui): array
    {
        $detail = Tarif::nuitsTarifees(
            (int) $bungalow['prix_base'],
            (string) $demande['arrivee'],
            (string) $demande['depart']
        );
        $nbNuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));
        $hauteSaison = self::contientHauteSaison($detail);
        $sejoursTermines = Remise::compterSejoursTermines($db, (string) $demande['email'], $aujourdhui);
        $remise = Remise::meilleure($sousTotal, $nbNuits, $sejoursTermines, $hauteSaison);
        $net = $sousTotal - $remise['montant'];
        $taxe = Taxe::calculer((int) $demande['adultes'], $nbNuits);

        return [
            'nuits' => $nbNuits,
            'sousTotal' => $sousTotal,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => Acompte::calculer($net, (string) $demande['arrivee'], $aujourdhui),
            'detail' => $detail,
        ];
    }

    /** Indique si au moins une nuit du détail est en haute saison selon R9. */
    private static function contientHauteSaison(array $detail): bool
    {
        foreach (array_column($detail, 0) as $nuit) {
            if (Tarif::estHauteSaison($nuit)) {
                return true;
            }
        }

        return false;
    }
}

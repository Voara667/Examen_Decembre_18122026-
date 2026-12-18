<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    private const SEUIL_REMISE_10 = 7;
    private const POURCENTAGE_REMISE_10 = 10;
    private const SEUIL_REMISE_15 = 14;
    private const POURCENTAGE_REMISE_15 = 15;
    private const SEUIL_FIDELITE_5 = 2;
    private const POURCENTAGE_FIDELITE_5 = 5;
    private const SEUIL_FIDELITE_8 = 5;
    private const POURCENTAGE_FIDELITE_8 = 8;
    private const TYPE_DUREE = 'longue durée';
    private const TYPE_FIDELITE = 'fidélité';
    private const TYPE_AUCUNE = 'aucune';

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

    /** Calcule le montant d'une remise avec l'arrondi demandé par R10. */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /** Compte les séjours confirmés terminés du client selon R9. */
    public static function compterSejoursTermines(PDO $db, string $email, string $aujourdhui): int
    {
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND LOWER(TRIM(email)) = :email
               AND depart <= :aujourdhui"
        );
        $requete->execute([
            ':email' => strtolower(trim($email)),
            ':aujourdhui' => $aujourdhui,
        ]);

        return (int) $requete->fetchColumn();
    }

    /** Retourne la remise de fidélité applicable selon R9. */
    public static function pourcentageFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= self::SEUIL_FIDELITE_8) {
            return self::POURCENTAGE_FIDELITE_8;
        }
        if ($sejoursTermines >= self::SEUIL_FIDELITE_5) {
            return self::POURCENTAGE_FIDELITE_5;
        }

        return 0;
    }

    /** Choisit une seule remise, la plus forte, avec priorité à la durée en cas d'égalité selon R10. */
    public static function meilleure(
        int $sousTotal,
        int $nbNuits,
        int $sejoursTermines,
        bool $hauteSaison
    ): array {
        $pourcentageDuree = self::pourcentageDuree($nbNuits);
        $pourcentageFidelite = self::pourcentageFidelite($sejoursTermines, $hauteSaison);

        if ($pourcentageDuree >= $pourcentageFidelite && $pourcentageDuree > 0) {
            $type = self::TYPE_DUREE;
            $pourcentage = $pourcentageDuree;
        } elseif ($pourcentageFidelite > 0) {
            $type = self::TYPE_FIDELITE;
            $pourcentage = $pourcentageFidelite;
        } else {
            $type = self::TYPE_AUCUNE;
            $pourcentage = 0;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => self::montant($sousTotal, $pourcentage),
        ];
    }
}

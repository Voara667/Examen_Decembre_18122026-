<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /** Calcule le pourcentage et le montant de la pénalité selon R13 et R14. */
    public static function penalite(int $net, string $arrivee, string $dateAnnulation): array
    {
        $jours = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaison = Tarif::estHauteSaison($arrivee);

        if ($hauteSaison && $jours >= 28) {
            $pourcentage = 0;
        } elseif ($hauteSaison && $jours >= 14) {
            $pourcentage = 30;
        } elseif ($hauteSaison && $jours >= 4) {
            $pourcentage = 70;
        } elseif (!$hauteSaison && $jours >= 14) {
            $pourcentage = 0;
        } elseif (!$hauteSaison && $jours >= 7) {
            $pourcentage = 30;
        } elseif (!$hauteSaison && $jours >= 2) {
            $pourcentage = 70;
        } else {
            $pourcentage = 100;
        }

        return [
            'pourcentage' => $pourcentage,
            'montant' => intdiv($net * $pourcentage + 50, 100),
        ];
    }

    /** Calcule le remboursement après déduction de la pénalité. */
    public static function remboursement(int $verse, int $penalite): int
    {
        return max(0, $verse - $penalite);
    }

    /** Calcule le reste dû après déduction de la somme déjà versée. */
    public static function resteDu(int $verse, int $penalite): int
    {
        return max(0, $penalite - $verse);
    }

    /** Annule logiquement une réservation confirmée et enregistre ses montants. */
    public static function annuler(PDO $db, int $id, string $dateAnnulation): array
    {
        $requete = $db->prepare(
            'SELECT statut, arrivee, depart, net, verse
             FROM reservation
             WHERE id = :id'
        );
        $requete->execute([':id' => $id]);
        $reservation = $requete->fetch(PDO::FETCH_ASSOC);

        if ($reservation === false) {
            return ['ok' => false, 'texte' => 'Réservation inconnue.'];
        }
        if ($reservation['statut'] !== 'CONFIRMEE') {
            return ['ok' => false, 'texte' => 'Réservation déjà annulée.'];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'texte' => 'Le séjour est terminé.'];
        }

        return self::enregistrerAnnulation($db, $id, $reservation, $dateAnnulation);
    }

    /** Calcule les montants et prépare le texte de confirmation. */
    private static function enregistrerAnnulation(
        PDO $db,
        int $id,
        array $reservation,
        string $dateAnnulation
    ): array {
        $penalite = self::penalite(
            (int) $reservation['net'],
            (string) $reservation['arrivee'],
            $dateAnnulation
        );
        $verse = (int) $reservation['verse'];
        $remboursement = self::remboursement($verse, $penalite['montant']);
        $resteDu = self::resteDu($verse, $penalite['montant']);

        if (!self::mettreAJourReservation($db, $id, $dateAnnulation, $penalite['montant'], $remboursement)) {
            return ['ok' => false, 'texte' => 'Réservation déjà annulée.'];
        }

        return [
            'ok' => true,
            'texte' => 'Annulation effectuée : pénalité ' . $penalite['montant']
                . ' Ar, remboursement ' . $remboursement . ' Ar, reste dû '
                . $resteDu . ' Ar.',
        ];
    }

    /** Enregistre la suppression logique seulement si la réservation est encore confirmée. */
    private static function mettreAJourReservation(
        PDO $db,
        int $id,
        string $dateAnnulation,
        int $montantPenalite,
        int $remboursement
    ): bool {
        $miseAJour = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annuleeLe
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([
            ':penalite' => $montantPenalite,
            ':remboursement' => $remboursement,
            ':annuleeLe' => $dateAnnulation,
            ':id' => $id,
        ]);

        return $miseAJour->rowCount() === 1;
    }
}

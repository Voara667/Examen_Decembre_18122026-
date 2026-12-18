<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /** Vérifie R2 pour les réservations confirmées et les périodes de fermeture. */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        return self::reservationsLibres(
            $db,
            $idBungalow,
            $arrivee,
            $depart,
            $ignorerReservation
        ) && self::fermeturesLibres($db, $idBungalow, $arrivee, $depart);
    }

    /** Vérifie qu'aucune réservation confirmée ne partage une nuit. */
    private static function reservationsLibres(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation
    ): bool {
        $sql = "SELECT COUNT(*) FROM reservation
            WHERE id_bungalow = :idBungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee";
        $parametres = [
            ':idBungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
        ];
        if ($ignorerReservation !== null) {
            $sql .= ' AND id <> :ignorerReservation';
            $parametres[':ignorerReservation'] = $ignorerReservation;
        }
        $requete = $db->prepare($sql);
        $requete->execute($parametres);

        return (int) $requete->fetchColumn() === 0;
    }

    /** Vérifie qu'aucune fermeture ne partage une nuit. */
    private static function fermeturesLibres(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart
    ): bool {
        $requete = $db->prepare(
            'SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :idBungalow
               AND debut < :depart
               AND fin > :arrivee'
        );
        $requete->execute([
            ':idBungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}

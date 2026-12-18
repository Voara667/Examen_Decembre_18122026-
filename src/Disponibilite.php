<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /** Vérifie R2 en recherchant une réservation confirmée qui partage une nuit. */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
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
}

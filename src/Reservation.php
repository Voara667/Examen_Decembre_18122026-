<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Reservation
{
    /** Enregistre une réservation après avoir verrouillé et revérifié la demande (R15). */
    public static function enregistrer(PDO $db, array $demande, string $aujourdhui): array
    {
        $db->exec('BEGIN IMMEDIATE');
        $transactionActive = true;

        try {
            $resultat = self::verifierEtEnregistrer($db, $demande, $aujourdhui);
            if (!$resultat['ok']) {
                $db->exec('ROLLBACK');
                $transactionActive = false;
                return $resultat;
            }

            $db->exec('COMMIT');
            $transactionActive = false;
            return $resultat;
        } catch (Throwable $exception) {
            if ($transactionActive) {
                $db->exec('ROLLBACK');
            }
            throw $exception;
        }
    }

    /** Refait les contrôles et insère la réservation dans la transaction ouverte. */
    private static function verifierEtEnregistrer(PDO $db, array $demande, string $aujourdhui): array
    {
        $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->execute([':id' => $demande['id_bungalow']]);
        $bungalow = $requete->fetch(PDO::FETCH_ASSOC);
        if ($bungalow === false) {
            return ['ok' => false, 'erreurs' => ['bungalow inexistant'], 'id' => null];
        }

        $erreurs = Validation::controler($demande, $bungalow, $aujourdhui);
        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs, 'id' => null];
        }

        $erreurs = Validation::controlerSejourMinimal($demande['arrivee'], $demande['depart']);
        if (!Disponibilite::estLibre($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Bungalow occupé sur ces dates';
        }
        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs, 'id' => null];
        }

        $devis = Devis::calculer($db, $demande, $bungalow, $aujourdhui);
        $id = self::inserer($db, $demande, $devis, $aujourdhui);

        return [
            'ok' => true,
            'erreurs' => [],
            'id' => $id,
            'acompte' => $devis['acompte'],
        ];
    }

    /** Insère les valeurs calculées et retourne l'identifiant créé. */
    private static function inserer(PDO $db, array $demande, array $devis, string $aujourdhui): int
    {
        $requete = $db->prepare(
            "INSERT INTO reservation
             (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
              statut, net, taxe, verse, cree_le)
             VALUES
             (:idBungalow, :nomClient, :email, :arrivee, :depart, :adultes, :enfants,
              :statut, :net, :taxe, :verse, :creeLe)"
        );
        $requete->execute([
            ':idBungalow' => $demande['id_bungalow'],
            ':nomClient' => $demande['nom_client'],
            ':email' => $demande['email'],
            ':arrivee' => $demande['arrivee'],
            ':depart' => $demande['depart'],
            ':adultes' => $demande['adultes'],
            ':enfants' => $demande['enfants'],
            ':statut' => 'CONFIRMEE',
            ':net' => $devis['net'],
            ':taxe' => $devis['taxe'],
            ':verse' => $devis['acompte'],
            ':creeLe' => $aujourdhui,
        ]);

        return (int) $db->lastInsertId();
    }
}

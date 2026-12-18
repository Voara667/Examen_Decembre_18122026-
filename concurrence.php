<?php
declare(strict_types=1);

// Deux connexions vérifient la disponibilité avant d'insérer.
// Sans verrou, elles peuvent toutes deux croire que le bungalow est libre.
// BEGIN IMMEDIATE réserve l'écriture avant la vérification.
// La seconde connexion attend ou échoue, puis voit la première réservation.

use Bungalows\Disponibilite;
use PDO;
use PDOException;
use RuntimeException;

require __DIR__ . '/vendor/autoload.php';

function ouvrirConnexion(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin, null, null, [PDO::ATTR_TIMEOUT => 0]);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

function insererReservation(PDO $db, string $arrivee, string $depart, string $email): void
{
    $requete = $db->prepare(
        "INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
          statut, net, taxe, verse, cree_le)
         VALUES (1, :nom, :email, :arrivee, :depart, 1, 0, 'CONFIRMEE', 1000, 0, 0, '2026-12-18')"
    );
    $requete->execute([
        ':nom' => 'Client Démonstration',
        ':email' => $email,
        ':arrivee' => $arrivee,
        ':depart' => $depart,
    ]);
}

function compterReservations(PDO $db, string $arrivee, string $depart): int
{
    $requete = $db->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1
           AND statut = 'CONFIRMEE'
           AND arrivee < :depart
           AND depart > :arrivee"
    );
    $requete->execute([':depart' => $depart, ':arrivee' => $arrivee]);

    return (int) $requete->fetchColumn();
}

$chemin = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($chemin === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

try {
    $dbInitialisation = ouvrirConnexion($chemin);
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $donnees = file_get_contents(__DIR__ . '/seed.sql');
    if ($schema === false || $donnees === false) {
        throw new RuntimeException('Impossible de lire le schéma ou les données de départ.');
    }
    $dbInitialisation->exec($schema);
    $dbInitialisation->exec($donnees);
    unset($dbInitialisation);

    $db1 = ouvrirConnexion($chemin);
    $db2 = ouvrirConnexion($chemin);
    $arriveeSansVerrou = '2028-04-10';
    $departSansVerrou = '2028-04-12';

    echo "PARTIE A — sans verrou\n";
    echo 'Connexion 1 : vérification, '
        . (Disponibilite::estLibre($db1, 1, $arriveeSansVerrou, $departSansVerrou) ? 'libre' : 'occupé')
        . PHP_EOL;
    echo 'Connexion 2 : vérification avant insertion, '
        . (Disponibilite::estLibre($db2, 1, $arriveeSansVerrou, $departSansVerrou) ? 'libre' : 'occupé')
        . PHP_EOL;
    insererReservation($db2, $arriveeSansVerrou, $departSansVerrou, 'client2@exemple.mg');
    echo "Connexion 2 : réservation insérée." . PHP_EOL;
    insererReservation($db1, $arriveeSansVerrou, $departSansVerrou, 'client1@exemple.mg');
    echo "Connexion 1 : réservation insérée après sa vérification précédente." . PHP_EOL;
    echo 'Réservations confirmées sur ces dates : '
        . compterReservations($db1, $arriveeSansVerrou, $departSansVerrou)
        . " (2 signifie double réservation)." . PHP_EOL . PHP_EOL;

    $arriveeAvecVerrou = '2028-04-20';
    $departAvecVerrou = '2028-04-22';
    echo "PARTIE B — avec BEGIN IMMEDIATE\n";
    $db1->exec('BEGIN IMMEDIATE');
    echo 'Connexion 1 : BEGIN IMMEDIATE, bungalow '
        . (Disponibilite::estLibre($db1, 1, $arriveeAvecVerrou, $departAvecVerrou) ? 'libre' : 'occupé')
        . '; transaction laissée ouverte.' . PHP_EOL;
    insererReservation($db1, $arriveeAvecVerrou, $departAvecVerrou, 'client1@exemple.mg');
    echo "Connexion 1 : réservation insérée, transaction toujours ouverte." . PHP_EOL;
    try {
        $db2->exec('BEGIN IMMEDIATE');
        insererReservation($db2, $arriveeAvecVerrou, $departAvecVerrou, 'client2@exemple.mg');
        $db2->exec('COMMIT');
        throw new RuntimeException('La connexion 2 aurait dû être bloquée par le verrou.');
    } catch (PDOException $exception) {
        if (!str_contains(strtolower($exception->getMessage()), 'locked')) {
            throw $exception;
        }
        echo 'Connexion 2 : seconde réservation refusée pendant le verrou : '
            . $exception->getMessage() . PHP_EOL;
    }
    $db1->exec('COMMIT');
    echo "Connexion 1 : COMMIT, réservation terminée." . PHP_EOL;
    echo 'Connexion 2 : nouvelle vérification après COMMIT, '
        . (Disponibilite::estLibre($db2, 1, $arriveeAvecVerrou, $departAvecVerrou) ? 'libre' : 'occupé')
        . " ; la réservation est donc refusée comme « bungalow occupé »." . PHP_EOL;
} finally {
    unset($db1, $db2);
    if (is_file($chemin) && !unlink($chemin)) {
        throw new RuntimeException('Impossible de supprimer la base temporaire.');
    }
}

<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Disponibilite;
use Bungalows\Reservation;
use Bungalows\Tarif;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $requete->execute([':id' => $d['id_bungalow']]);
    $bungalow = $requete->fetch();
    $erreurs = [];

    if ($bungalow === false) {
        $erreurs[] = 'bungalow inexistant';
    } else {
        $erreurs = Validation::controler($d, $bungalow, $jour);
        if ($erreurs === []) {
            if (!Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
                $erreurs[] = 'Bungalow occupé sur ces dates';
            }
            $nuits = count(Dates::nuits($d['arrivee'], $d['depart']));
            $minimum = Tarif::sejourMinimal($d['arrivee'], $d['depart']);
            if ($nuits < $minimum) {
                $erreurs[] = 'séjour minimum de ' . $minimum . ' nuits';
            }
        }
    }

    $resultat = ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    if ($erreurs === []) {
        $devis = Devis::calculer($db, $d, $bungalow, $jour);
        $libelleRemise = 'Remise (' . $devis['remise']['type'];
        if ($devis['remise']['pourcentage'] > 0) {
            $libelleRemise .= ', ' . $devis['remise']['pourcentage'] . ' %';
        }
        $libelleRemise .= ')';
        $resultat = [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', $devis['nuits'] . ' nuits'],
                ['Sous-total', $devis['sousTotal']],
                [$libelleRemise, $devis['remise']['montant']],
                ['Net', $devis['net']],
                ['Taxe de séjour', $devis['taxe']],
                ['Total', $devis['total']],
                ['Acompte', $devis['acompte']],
            ],
            'detail' => $devis['detail'],
            'reservable' => true,
        ];
    }

    page([
        'saisie' => $d,
        'resultat' => $resultat,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $resultat = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    page([
        'message' => [
            'type' => $resultat['ok'] ? 'ok' : 'erreur',
            'texte' => $resultat['texte'],
        ],
    ]);
});

Flight::route('POST /reserver', function (): void {
    $resultat = Reservation::enregistrer(Base::ouvrir(), demande(), jourDuFormulaire());
    $texte = $resultat['ok']
        ? 'Réservation enregistrée, acompte versé : '
            . number_format($resultat['acompte'], 0, ',', ' ') . ' Ar'
        : implode(', ', $resultat['erreurs']);

    page([
        'message' => [
            'type' => $resultat['ok'] ? 'ok' : 'erreur',
            'texte' => $texte,
        ],
    ]);
});

Flight::start();

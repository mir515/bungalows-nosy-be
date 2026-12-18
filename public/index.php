<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Tarif;
use Bungalows\ValidateurDemande;

Flight::set('flight.views.path', __DIR__ . '/../app/views');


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
        'recherche' => null,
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

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus

Flight::route('POST /devis', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();

    $db = Base::ouvrir();
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $d['id_bungalow']]);
    $bungalow = $stmt->fetch() ?: null;

    $validateur = new ValidateurDemande();
    $erreurs = $validateur->valider($d, $jour, $bungalow);

    $nuits = [];
    if ($erreurs === []) {
        $nuits = Dates::nuits($d['arrivee'], $d['depart']);

        $dispo = new Disponibilite($db);
        if (!$dispo->estDisponible($d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Le bungalow est indisponible sur ces dates.';
        }

        $erreurSejourMin = Tarif::validerSejourMinimal($nuits);
        if ($erreurSejourMin !== null) {
            $erreurs[] = $erreurSejourMin;
        }
    }

    if ($erreurs !== []) {
        page(['saisie' => $d, 'resultat' => ['erreurs' => $erreurs]]);
        return;
    }

    $prixBase = (int) $bungalow['prix_base'];
    $detail = [];
    $sousTotal = 0;
    foreach ($nuits as $nuit) {
        $prix = Tarif::prixNuit($nuit, $prixBase);
        $detail[] = [$nuit, $prix];
        $sousTotal += $prix;
    }

    $pourcentageDuree = Tarif::remiseLongueDuree(count($nuits));
    $hauteSaison = false;
    foreach ($nuits as $nuit) {
        if (Tarif::estHauteSaison($nuit)) {
            $hauteSaison = true;
            break;
        }
    }

    $stmt = $db->prepare("SELECT COUNT(*) FROM reservation
        WHERE statut = 'CONFIRMEE' AND depart <= :jour AND LOWER(TRIM(email)) = LOWER(TRIM(:email))");
    $stmt->execute([':jour' => $jour, ':email' => $d['email']]);
    $sejoursTermines = (int) $stmt->fetchColumn();
    $pourcentageFidelite = $hauteSaison ? 0 : Tarif::remiseFidelite($sejoursTermines);

    [$typeRemise, $pourcentageRemise] = Tarif::remiseRetenue($pourcentageDuree, $pourcentageFidelite);
    $montantRemise = Tarif::montantRemise($sousTotal, $pourcentageRemise);
    $net = $sousTotal - $montantRemise;
    $taxe = 2000 * $d['adultes'] * min(count($nuits), 7);
    $total = $net + $taxe;
    $joursAvantArrivee = Dates::ecartJours($jour, $d['arrivee']);
    $acompte = Tarif::acompte($net, $joursAvantArrivee);
    $lignes = [
        ['Nombre de nuits', (string) count($nuits)],
        ['Sous-total', $sousTotal],
        ['Remise retenue — ' . $typeRemise . ' (' . $pourcentageRemise . ' %)', $montantRemise],
        ['Net après remise', $net],
        ['Taxe de séjour (à payer sur place)', $taxe],
        ['Total (net + taxe)', $total],
        ['Acompte à payer en ligne', $acompte],
    ];

    page([
        'saisie' => $d,
        'resultat' => ['lignes' => $lignes, 'detail' => $detail],
        'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $db = Base::ouvrir();
    $annulation = new Annulation($db);
    $res = $annulation->annuler((int) $id, jourDuFormulaire());

    if (!$res['ok']) {
        page(['message' => ['type' => 'erreur', 'texte' => $res['erreur']]]);
        return;
    }

    $det = $res['details'];
    $fmt = fn (int $n): string => number_format($n, 0, ',', ' ') . ' Ar';
    $texte = sprintf(
        'Réservation #%d annulée (%d %% : pénalité %s, remboursement %s, reste dû %s).',
        (int) $id,
        $det['pourcentage'],
        $fmt($det['penalite']),
        $fmt($det['remboursement']),
        $fmt($det['reste_du'])
    );
    page(['message' => ['type' => 'ok', 'texte' => $texte]]);
});

Flight::route('POST /prochaine-arrivee', function (): void {
    $data = Flight::request()->data;
    $idBungalow = (int) $data->id_bungalow;
    $nbNuits = max(1, (int) $data->nuits);
    $debut = trim((string) $data->debut);
    if ($debut === '') {
        $debut = jourDuFormulaire();
    }

    $db = Base::ouvrir();
    $stmt = $db->prepare('SELECT id FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $idBungalow]);
    $existe = $stmt->fetch() !== false;

    $arriveeLibre = null;
    if ($existe && Dates::lire($debut) !== null) {
        $arriveeLibre = (new Disponibilite($db))->prochaineArriveeLibre($idBungalow, $nbNuits, $debut);
    }

    page([
        'recherche' => [
            'id_bungalow' => $idBungalow,
            'nuits' => $nbNuits,
            'debut' => $debut,
            'arrivee' => $arriveeLibre,
            'depart' => $arriveeLibre !== null ? Dates::ajouter($arriveeLibre, $nbNuits) : null,
            'executee' => true,
        ],
    ]);
});

//   POST /reserver       enregistre la réservation

Flight::start();

<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Gestion des annulations de réservation (niveau 3 : R13+).
 */
final class Annulation
{
    public const SEUIL_GRATUIT_JOURS = 14;
    public const SEUIL_MOYEN_JOURS = 7;
    public const SEUIL_ELEVE_JOURS = 2;

    public const PENALITE_GRATUITE = 0;
    public const PENALITE_MOYENNE = 30;
    public const PENALITE_ELEVEE = 70;
    public const PENALITE_TOTALE = 100;

    private const BASE_POURCENTAGE = 100;
    private const DEMI_POURCENTAGE = 50;

    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * R13 : détermine le pourcentage de pénalité selon le nombre de jours avant l'arrivée.
     */
    public static function pourcentagePenalite(int $joursAvant, int $facteurSeuils = 1): int
    {
        if ($joursAvant >= self::SEUIL_GRATUIT_JOURS * $facteurSeuils) {
            return self::PENALITE_GRATUITE;
        }
        if ($joursAvant >= self::SEUIL_MOYEN_JOURS * $facteurSeuils) {
            return self::PENALITE_MOYENNE;
        }
        if ($joursAvant >= self::SEUIL_ELEVE_JOURS * $facteurSeuils) {
            return self::PENALITE_ELEVEE;
        }
        return self::PENALITE_TOTALE;
    }

    /**
     * R13 : calcule pénalité, remboursement et reste dû (entiers en ariary).
     *
     * @return array{jours_avant:int, pourcentage:int, penalite:int, remboursement:int, reste_du:int}
     */
    public static function calculerMontants(
        int $net,
        int $verse,
        string $arrivee,
        string $dateAnnulation,
        int $facteurSeuils = 1
    ): array {
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);
        $pourcentage = self::pourcentagePenalite($joursAvant, $facteurSeuils);
        $penalite = intdiv($net * $pourcentage + self::DEMI_POURCENTAGE, self::BASE_POURCENTAGE);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant' => $joursAvant,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }

    /**
     * Annule logiquement une réservation existante.
     *
     * @return array{ok:bool, erreur?:string, details?:array{jours_avant:int, pourcentage:int, penalite:int, remboursement:int, reste_du:int}}
     */
    public function annuler(int $idReservation, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'erreur' => "La date d'annulation n'est pas une date valide (format AAAA-MM-JJ attendu)."];
        }

        $stmt = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $idReservation]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'erreur' => "Réservation #$idReservation introuvable."];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'erreur' => "La réservation #$idReservation est déjà annulée."];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'erreur' => "Impossible d'annuler : le séjour est déjà terminé."];
        }

        $details = self::calculerMontants(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $reservation['arrivee'],
            $dateAnnulation
        );

        $update = $this->db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annulee_le
             WHERE id = :id"
        );
        $update->execute([
            ':penalite' => $details['penalite'],
            ':remboursement' => $details['remboursement'],
            ':annulee_le' => $dateAnnulation,
            ':id' => $idReservation,
        ]);

        return ['ok' => true, 'details' => $details];
    }
}

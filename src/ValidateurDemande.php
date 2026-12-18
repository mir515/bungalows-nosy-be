<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Validation des demandes de séjour (règles métier de niveau 1).
 */
final class ValidateurDemande
{
    /**
     * R1 : vérifie que les dates sont de vraies dates au format AAAA-MM-JJ,
     * que l'arrivée n'est pas dans le passé par rapport à $jour (jour même permis),
     * et que le départ est strictement après l'arrivée.
     *
     * @return string[] Liste des messages d'erreur (vide si valide)
     */
    public function validerDates(string $arrivee, string $depart, string $jour): array
    {
        $erreurs = [];

        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivée n'est pas une date valide (format AAAA-MM-JJ attendu).";
        }
        if (Dates::lire($depart) === null) {
            $erreurs[] = "La date de départ n'est pas une date valide (format AAAA-MM-JJ attendu).";
        }
        if (Dates::lire($jour) === null) {
            $erreurs[] = "La date du jour n'est pas une date valide (format AAAA-MM-JJ attendu).";
        }

        // Si une date est invalide, seul ce refus s'affiche (pas de comparaison possible).
        if ($erreurs !== []) {
            return $erreurs;
        }

        if ($arrivee < $jour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
        }

        return $erreurs;
    }
}

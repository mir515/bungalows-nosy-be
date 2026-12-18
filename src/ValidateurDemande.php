<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Validation des demandes de séjour (règles métier de niveau 1).
 */
final class ValidateurDemande
{
    /**
    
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

    
    public function validerCapacite(int $adultes, int $enfants, int $capacite): ?string
    {
        $placesNecessaires = $adultes + intdiv(max(0, $enfants) + 1, 2);
        if ($placesNecessaires > $capacite) {
            return "Capacité dépassée ($placesNecessaires places nécessaires pour $capacite disponibles).";
        }
        return null;
    }

  
    public function validerDuree(string $arrivee, string $depart): ?string
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > 30) {
            return "Un séjour dure 30 nuits au plus ($nuits nuits demandées).";
        }
        return null;
    }

    /**
     * R4 : vérifie qu'il y a au moins un adulte.
     */
    public function validerAdultes(int $adultes): ?string
    {
        if ($adultes < 1) {
            return "Il faut au moins un adulte.";
        }
        return null;
    }

    /**
  
     * @param array{arrivee:string, depart:string, adultes:int, enfants:int} $demande
     * @param array{capacite:int}|null $bungalow
     * @return string[]
     */
    public function valider(array $demande, string $jour, ?array $bungalow): array
    {
        $erreursDates = $this->validerDates($demande['arrivee'], $demande['depart'], $jour);

        if (
            Dates::lire($demande['arrivee']) === null
            || Dates::lire($demande['depart']) === null
            || Dates::lire($jour) === null
        ) {
            return $erreursDates;
        }

        $erreurs = $erreursDates;

        $erreurDuree = $this->validerDuree($demande['arrivee'], $demande['depart']);
        if ($erreurDuree !== null) {
            $erreurs[] = $erreurDuree;
        }

        $erreurAdultes = $this->validerAdultes($demande['adultes']);
        if ($erreurAdultes !== null) {
            $erreurs[] = $erreurAdultes;
        }

        if ($bungalow === null) {
            $erreurs[] = "Bungalow inexistant.";
            return $erreurs;
        }

        $erreurCapacite = $this->validerCapacite($demande['adultes'], $demande['enfants'], (int) $bungalow['capacite']);
        if ($erreurCapacite !== null) {
            $erreurs[] = $erreurCapacite;
        }

        return $erreurs;
    }
}

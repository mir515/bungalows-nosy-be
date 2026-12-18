<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Règles de tarification des séjours (niveau 2 : R5+).
 */
final class Tarif
{
    public const SAISON_HAUTE = 150;
    public const SAISON_MOYENNE = 120;
    public const SAISON_BASSE = 100;
    public const WEEKEND_MAJORATION = 120;
    public const SEMAINE_NORMAL = 100;

    private const FETES_DEBUT = '12-24';
    private const FETES_FIN = '01-01';

    public const SEJOUR_MIN_FETES = 5;
    public const SEJOUR_MIN_HAUTE_SAISON = 3;
    public const SEJOUR_MIN_DEFAUT = 1;

 
    public static function coefficientSaison(string $nuit): int
    {
        $mmjj = substr($nuit, 5, 5);

        if (($mmjj >= '07-15' && $mmjj <= '09-15') || $mmjj >= '12-15' || $mmjj <= '01-05') {
            return self::SAISON_HAUTE;
        }

        if (($mmjj >= '05-01' && $mmjj <= '07-14') || ($mmjj >= '09-16' && $mmjj <= '11-30')) {
            return self::SAISON_MOYENNE;
        }

        return self::SAISON_BASSE;
    }


    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === self::SAISON_HAUTE;
    }

    
    public static function libelleSaison(string $nuit): string
    {
        return match (self::coefficientSaison($nuit)) {
            self::SAISON_HAUTE => 'haute (150 %)',
            self::SAISON_MOYENNE => 'moyenne (120 %)',
            default => 'basse (100 %)',
        };
    }


    public static function coefficientWeekend(string $nuit): int
    {
        $d = Dates::lire($nuit);
        if ($d === null) {
            return self::SEMAINE_NORMAL;
        }
        $jourSemaine = (int) $d->format('N');
        return ($jourSemaine === 5 || $jourSemaine === 6)
            ? self::WEEKEND_MAJORATION
            : self::SEMAINE_NORMAL;
    }

    
    public static function prixNuit(string $nuit, int $prixBase): int
    {
        $numerateur = $prixBase * self::coefficientSaison($nuit) * self::coefficientWeekend($nuit);
        return intdiv($numerateur + 5000, 10000);
    }

    /**
     * @param string[] $nuits
     */
    public static function sejourMinimal(array $nuits): int
    {
        $minimum = self::SEJOUR_MIN_DEFAUT;
        foreach ($nuits as $nuit) {
            $mmjj = substr($nuit, 5, 5);
            if ($mmjj >= self::FETES_DEBUT || $mmjj <= self::FETES_FIN) {
                return self::SEJOUR_MIN_FETES;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = self::SEJOUR_MIN_HAUTE_SAISON;
            }
        }
        return $minimum;
    }

    /**
     *
     * @param string[] $nuits
     */
    public static function validerSejourMinimal(array $nuits): ?string
    {
        $minimum = self::sejourMinimal($nuits);
        $nbNuits = count($nuits);
        if ($nbNuits < $minimum) {
            return "Séjour minimal non respecté : $minimum nuits minimum pour ces dates ($nbNuits demandée(s)).";
        }
        return null;
    }
}

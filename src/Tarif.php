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
}

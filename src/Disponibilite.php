<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Contrôle de disponibilité d'un bungalow (règle R2).
 */
final class Disponibilite
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * Retourne true si le bungalow est libre sur toutes les nuits de [$arrivee, $depart[.
     * Permet d'ignorer une réservation existante (utile pour modifier un séjour).
     */
    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): bool {
        return $this->compterConflits($idBungalow, $arrivee, $depart, $ignorerReservationId) === 0;
    }

    /**
     * Compte en une seule requête SQL les réservations CONFIRMEE et fermetures en conflit.
     */
    public function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): int {
        $filtreIgnorer = $ignorerReservationId !== null ? 'AND id != :ignorer_id' : '';

        $sql = "
            SELECT COUNT(*) FROM (
                SELECT id FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart > :arrivee
                  $filtreIgnorer
                UNION ALL
                SELECT id FROM fermeture
                WHERE id_bungalow = :id_bungalow_f
                  AND debut < :depart_f
                  AND fin > :arrivee_f
            )
        ";

        $stmt = $this->db->prepare($sql);
        $params = [
            ':id_bungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
            ':id_bungalow_f' => $idBungalow,
            ':depart_f' => $depart,
            ':arrivee_f' => $arrivee,
        ];
        if ($ignorerReservationId !== null) {
            $params[':ignorer_id'] = $ignorerReservationId;
        }

        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}

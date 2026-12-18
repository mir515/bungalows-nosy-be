-- Refuse toute nouvelle réservation confirmée qui chevauche une réservation
-- confirmée du même bungalow. Les dates sont des intervalles [arrivee, depart[.
CREATE TRIGGER IF NOT EXISTS reservation_refuse_chevauchement
BEFORE INSERT ON reservation
FOR EACH ROW
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
    SELECT 1
    FROM reservation AS r
    WHERE r.id_bungalow = NEW.id_bungalow
      AND r.statut = 'CONFIRMEE'
      AND r.arrivee < NEW.depart
      AND r.depart > NEW.arrivee
 )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

-- Démonstration : exécuter avec sqlite3 sur une base contenant schema.sql.
-- La première insertion réussit ; la seconde échoue avec « CHEVAUCHEMENT ».
-- La transaction est annulée pour ne pas conserver la réservation de démonstration.
BEGIN;

INSERT INTO reservation
    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
     statut, net, taxe, verse, cree_le)
VALUES
    (1, 'Démo trigger', 'demo-trigger@example.test', '2030-02-10', '2030-02-12',
     1, 0, 'CONFIRMEE', 1000, 0, 300, '2026-12-18');

INSERT INTO reservation
    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
     statut, net, taxe, verse, cree_le)
VALUES
    (1, 'Démo chevauchement', 'demo-overlap@example.test', '2030-02-11', '2030-02-13',
     1, 0, 'CONFIRMEE', 1000, 0, 300, '2026-12-18');

ROLLBACK;

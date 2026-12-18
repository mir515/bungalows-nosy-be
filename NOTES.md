# Notes du binôme

**Binôme :** RALAMBOTRIMO Mirindra Princy (ETU3927, A) et RANDRIAMBOLA Itiela (ETU3877, B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A (ETU3927) | Personne B (ETU3877) |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

- `src/Base.php` : connexion PDO SQLite (base applicative `data/bungalows.sqlite` et base en mémoire pour les tests).
- `src/Dates.php` : lecture stricte des dates `AAAA-MM-JJ`, écart en jours, ajout de jours et génération de la liste des nuits.
- `src/ValidateurDemande.php` : validation des règles  (format et cohérence des dates),  (capacité) et  (durée max 30 nuits et au moins un adulte).
- `src/Disponibilite.php` : contrôle de disponibilité  en une seule requête SQL (`UNION ALL` sur `reservation` `CONFIRMEE` et `fermeture`), avec option pour ignorer une réservation.
- `src/Tarif.php` : calcul des coefficients de saison , majoration week-end et prix de nuit , séjour minimal , remises  et acompte .
- `src/Annulation.php` : calcul des paliers de pénalité hors/en haute saison , remboursement, reste dû et annulation logique en base.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date invalide (`2027-02-30` ou `2027-2-5`) accompagnée d'autres erreurs | Court-circuiter et n'afficher que le refus de date invalide | Test `curl` sur `POST /devis` |
| 2 | R2 | Arrivée le jour du départ d'une autre réservation ou d'une réouverture | Utiliser des comparaisons strictes `arrivee < :depart AND depart > :arrivee` | `POST /devis` : Ylang `16→18/01` et Vanille `8→10/03` acceptés |
| 3 | R3 | Nombre impair d'enfants (ex. `2` adultes + `1` enfant pour `2` places) | Arrondi entier supérieur `intdiv($enfants + 1, 2)` sans `float` | `POST /devis` : Ylang `2/1` refusé, Vanille `2/4` accepté |
| 4 | R7 | Séjour de `3` nuits du `24` au `27` décembre (entre `24/12` et `01/01`) | Retourner `5` nuits minimum dès qu'une nuit tombe dans la plage des fêtes | `POST /devis` : `24→27/12/2027` refusé |
| 5 | R14 | Arrivée le `14/07` (saison moyenne) suivie de nuits en haute saison (`15/07`), annulée 13 j avant | Tester uniquement la nuit d'arrivée (`$reservation['arrivee']`), donc seuils non doublés (`30 %`) | Test PHP CLI sur `Annulation` avec `Base::enMemoire()` |
| 6 | R13 | Annulation à la date du départ ou après (`dateAnnulation >= depart`) | Refuser l'annulation car le séjour est terminé | Test PHP CLI sur `Annulation::annuler()` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison| Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 (4 à 13 en haute saison) | 70 % | 70 % |
| 0 ou 1 (0 à 3 en haute saison), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. **Condition unique de chevauchement (R2)** : `arrivee1 < depart2 AND depart1 > arrivee2`. Tableau : `10→14 / 14→16` → Non ; `10→14 / 13→15` → Oui ; `10→20 / 12→13` → Oui ; `10→12 / 10→12` → Oui.
2. **Arrivée le jour d'un départ (R2)** : Le jour du départ n'est pas une nuit occupée (le client sort le matin et le suivant arrive l'après-midi). Exemple : dans les données initiales, Rakoto part d'Ylang le `2027-01-14` et Rasoa Miora arrive le `2027-01-14`.
3. **« Non cumulable » (R10) vs « non applicable » (R9)** : Dans C, la remise de fidélité (8 %) existe mais est écartée car une seule remise s'applique (10 % longue durée > 8 %). Dans E, la remise de fidélité est *non applicable* (0 %) dès le départ car le séjour comporte au moins une nuit en haute saison.
4. **Taxe plafonnée (R11, exemple F)** : La taxe de `2 000 Ar` par adulte et par nuit ne s'applique que sur les `7` premières nuits (`2 000 × 2 adultes × 7 = 28 000 Ar` pour `14` nuits).
5. **Annulation 13 jours avant le 14 vs 15 juillet (R14)** : Seule la nuit d'arrivée compte : le `14/07` est en saison moyenne (seuil normal `7–13 j` → `30 %`), alors que le `15/07` est en haute saison (seuils doublés `4–13 j` → `70 %`).
6. **Erreur du `DELETE` à l'annulation** : Supprimer la ligne ferait perdre la traçabilité financière et historique, notamment le montant déjà **versé** (`verse`), la **pénalité** appliquée (`penalite`), le **remboursement** dû (`remboursement`) et la date d'annulation (`annulee_le`).
7. **Double réservation et `BEGIN IMMEDIATE` (R15)** : Sans verrou : Client A lit (libre) → Client B lit (libre) → A insère → B insère → double réservation. Avec `BEGIN IMMEDIATE`, SQLite pose un verrou d'écriture dès le début : B est bloqué en attente de la fin de la transaction de A (`COMMIT`/`ROLLBACK`), puis lit la réservation de A et est refusé.

## Bogue le plus instructif

- **Symptôme** : lors de l'implémentation de R5, la classe `Tarif` retournait les bons coefficients en CLI mais rien ne changeait dans l'interface web.
- **Cause** : `POST /devis` dans `public/index.php` n'appelait pas encore `Tarif` et n'affichait que « Demande acceptable. ».
- **Correction** : branchement de `Tarif` dans `POST /devis` puis, lors du paramétrage de R7, isolation des modifications pour ne pas altérer les règles déjà validées (`ValidateurDemande.php`).

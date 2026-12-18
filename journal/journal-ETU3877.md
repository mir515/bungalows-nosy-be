# Journal de bord individuel

**Nom et prénom :** RANDRIAMBOLA Itiela
**Numéro étudiant :** ETU3877
**Binôme avec :** RALAMBOTRIMO Mirindra Princy (ETU3927)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 13h00| 1 | Disponiblite (R2) | `6729417` | Ylang 14→16 jan 2027, 13→15 jan 2027, 12→16 jan 2027 → refus  ; Ylang 16→18 jan 2027 (arrivée le jour d'un départ) → accepté | |
| 1 | 18/12 14h06 | 2 | Ajout de la remise de longue durée (R8) | `af8a3d1` | Séjours de 6 nuits : 0 % ; 7 nuits : 10 % ; 14 nuits : 15 % | |
| 2 | 18/12 14h12 | 2 | Ajout de la remise de fidélité (R9) |`93e3d44` | Cas à vérifier : 2 séjours terminés → 5 % ; 5 → 8 % ; haute saison → remise de fidélité non applicable ; courriel comparé sans casse ni espaces autour (non exécutés) | |
| 3 | 18/12 14h19 | 2 | Application des remises non cumulables (R10) | `e272318` | Cas à vérifier : la remise la plus forte est retenue ; en cas d'égalité, la remise de durée est choisie ; remise arrondie à l'ariary, puis net affiché (non exécutés) | |
| 4 | 18/12 14h28 | 2 | Calcul de la taxe de séjour (R11) | `0394689` | Cas à vérifier : 2 adultes × 3 nuits → 12 000 Ar ; enfants exonérés ; 8 nuits → taxe plafonnée à 7 nuits | |
| 5 | 18/12 14h32 | 2 | Calcul de l'acompte (R12) | `e9871b3` | Cas à vérifier : arrivée dans 6 jours → net entier ; dans 7 jours → 30 % arrondi au millier supérieur, hors taxe | |
| 6 | 18/12 15h13 | 3 | Réservation atomique avec verrou SQLite (R15) | `a045827` | Cas à vérifier : disponibilité contrôlée puis réservation insérée sous `BEGIN IMMEDIATE` ; deux demandes simultanées pour les mêmes dates ne peuvent pas toutes deux réussir | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `03dd889` | Les contrôles de dates, de capacité et de durée sont bien séparés. | |
| 2 | `94ddbb3` | Les saisons, les week-ends et la durée minimale sont pris en compte dans le tarif. | |
| 3 | `6b45444` | Les paliers de pénalité et le calcul du remboursement sont clairs. | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | f15dd73 |
| 2 | `niveau-2` | 5bdf9e7 |
| 3 | `niveau-3` | 0ef5886 |

# Journal de bord individuel

**Nom et prénom :** RALAMBOTRIMO Mirindra Princy
**Numéro étudiant :** ETU3927
**Binôme avec :** RANDRIAMBOLA Itiela (ETU3877)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 11h37| 1 | controle date (R1) | `361c609` | Vanille 30/02/2027 : refus ; 10→10/02 : refus ; Ylang 10→12/12/2026 : refus ; 18→19/12/2026 : accepté | |
| 1 | 18/12 11h47 | 1 | Contrôle de capacité (R3) | `90afadc` | Ylang (2 places), 2 adultes / 1 enfant (3 places nécessaires) → refus (Capacité dépassée) ; Vanille (4 places), 2 adultes / 4 enfants (4 places nécessaires) → accepté | |
| 2 | 18/12 12h03 | 1 | sejour (R4) | `03dd889` | 0 adulte / 1 enfant → refus ; 10 février → 13 mars 2027 (31 nuits) → refus| |
| 3 | 18/12 13h31 | 2 | Ajout des pourcentage pour les saisons(R5) | `d3e751b` | 2027-07-14 → 2027-07-16 : en moyenne saison (120 %)| |
| 4 | 18/12 13h43 | 2 | Majoration Week-end (R6) | `d5fa270` | le bungalow Vanille , la nuit du vendredi 16 juillet 2027 (haute saison et week-end) | |
| 5 | 18/12 14h15 | 2 | Séjour minimal (R7) | `94ddbb3` | Vanille 24→27 dec 2027 : refus ; 14→16 juil 2027 : refus ; 20→23 dec 2027 : accepte | |
| 6 | 18/12 15h00 | 3 | Pénalité d'annulation (R13) | `6b45444` | 2026-12-27 (14 j avant) → 0 % : pénalité 0 Ar, remboursement 137 000 Ar, reste dû 0 Ar | |
| 7 | 18/12 15h15 | 3 | Haute saison (R14) | `e898104` | éjour Vanille du 10 au 15 août 2027 (arrivée en haute saison) : 0 % de pénalité à 28 jours (13 juillet), 70 % à 13 jours et 4 jours (28 juillet et 6 août : 1 020 600 Ar), 100 % à 3 jours (7 août : 1 458 000 Ar). Arrivée le 14 juillet (saison moyenne) annulée 13 jours avant : 30 % (seuils non doublés) | |

  
2027-01-03 (7 j avant) → 30 % : pénalité 136 800 Ar, remboursement 200 Ar, reste dû 0 Ar

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `6729417` | Requête SQL `UNION ALL` OK, bien penser aux tests sur les périodes de fermeture (`Vanille`) |  |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | f15dd73 |
| 2 | `niveau-2` | 5bdf9e7 |
| 3 | `niveau-3` | 0ef5886 |

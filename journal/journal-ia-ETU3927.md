# Journal d'usage de l'IA individuel

**Nom et prénom :** RALAMBOTRIMO Mirindra Princy
**Numéro étudiant :** ETU3927
**Binôme avec :** RANDRIAMBOLA Itiela (ETU3877)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | 14h15 | Antigravity | Paramétrage des seuils de séjour minimal (R7) avec des constantes | Modifiée | Annulé les modifications faites par l'IA sur les règles déjà validées (`ValidateurDemande.php`) | Vanille 24→27 déc : refus ; 14→16 juil : refus ; 20→23 déc : accepté | `94ddbb3` |
| 1 | 15h15 | Antigravity | Vérification du doublement des seuils d'annulation en haute saison (R14) | Gardée | Relecture du test sur la nuit d'arrivée uniquement | Vanille 10→15 août : 28 j (0 %), 13 j (70 %), 3 j (100 %) ; arrivée 14/07 à 13 j (30 %) | `e898104` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Lors de R5, l'IA n'avait créé que la méthode dans `Tarif.php` sans l'appeler dans `POST /devis`, et lors de la paramétrisation de R7 elle avait aussi modifié `ValidateurDemande.php` déjà validé ; je l'ai repéré en testant l'interface 
2. Une chose comprise grâce à elle : L'arrondi à l'entier le plus proche sans `float` grâce à `intdiv(valeur + diviseur / 2, diviseur)`, et la différence entre le format affiché par `<input type="date">` (`JJ/MM/AAAA`) et la valeur envoyée (`AAAA-MM-JJ`)
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R14 — seule la nuit d'arrivée détermine si les seuils de jours d'annulation (14, 7, 2) sont doublés (28, 14, 4), indépendamment des autres nuits du séjour

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

# Journal d'usage de l'IA individuel

**Nom et prénom :** RANDRIAMBOLA Itiela
**Numéro étudiant :** ETU3877
**Binôme avec :** RALAMBOTRIMO Mirindra Princy (ETU3927)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 14h06 | Assistant IA (Codex) | Intégrer les remises R8 au devis | Gardée | J'ai précisé les règles souhaitées. | Cas notés | `af8a3d1` |
| 2 | 15h13 | Assistant IA (Codex) | Sécuriser la réservation avec R15 | Gardée | J'ai demandé le contrôle et l'enregistrement dans la même transaction. | Concurrence testée | `a045827` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : La route `/reserver` manquait ; je l'ai repéré en relisant le parcours du devis.
2. Une chose comprise grâce à elle : `BEGIN IMMEDIATE` verrouille la base avant le contrôle de disponibilité.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R15 : vérifier la disponibilité et enregistrer dans la même transaction.

L'IA m'a donné quelques coups de main, mais j'ai fait l'essentiel du projet moi-même.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

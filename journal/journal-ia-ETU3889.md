# Journal d'usage de l'IA individuel

**Nom et prénom :** RANJOHANJATO Samuel Fortunat
**Numéro étudiant :** ETU3889
**Binôme avec :** ANDRIANTSITOHAINA Voaratiana Mamode (ETU4587)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 14h00 | Claude (Sonnet) | Idées pour écrire la condition de chevauchement des réservations et fermetures (R2) | Modifiée | Remplacement de `<=` par `<` pour autoriser le départ et l'arrivée le même jour | Essais manuels sur Ylang et Vanille | `0552f34` |
| 2 | 15h30 | GitHub Copilot | Complétion répétitive des conditions pour les remises longue durée (R8) et fidélité (R9, R10) | Modifiée | Correction de la sélection de la meilleure remise entre les deux | Test 5 nuits, 5 séjours : fidélité 8 % (74 880 Ar) | `89b4adf` |
| 3 | 15h50 | GitHub Copilot | Squelette répétitif des calculs de taxe de séjour (R11) et d'acompte (R12) | Gardée | Vérification des formules et des arrondis | Test 2 adultes, 14 nuits : 28 000 Ar | `e395aab` |
| 4 | 16h05 | Claude (Sonnet) | Idée d'organisation pour assembler la classe `Devis` et la route `/devis` | Modifiée | Adaptation aux noms de méthodes créés par mon binôme | Relecture du code et test global de la route | `8c0115a` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Copilot cumulait la remise longue durée et la fidélité au lieu de prendre uniquement la meilleure (R9) ; je l'ai vu en vérifiant le montant calculé à la main.
2. Une chose comprise grâce à elle : La différence entre un chevauchement strict (`<`) et large (`<=`) quand un client part le jour même où un autre arrive.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2 (disponibilité), en comparant simplement l'intervalle demandé avec les réservations actives et les périodes de fermeture.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [] Je peux expliquer l'ensemble du code livré.
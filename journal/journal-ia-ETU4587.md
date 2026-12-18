# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANTSITOHAINA Voaratiana Mamode
**Numéro étudiant :** ETU4587
**Binôme avec :** RANJOHANJATO Samuel Fortunat (ETU3889)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h25 | Claude (Sonnet) | Idées de structure pour valider les dates (R1) et la capacité (R3, R4) | Modifiée | Simplification des conditions de validation et adaptation au format du projet | 12 tests (1A-1 et 1A-2) : 0 échec | `ale4065` |
| 2 | 14h55 | GitHub Copilot | Complétion répétitive des conditions de bornes pour les saisons (R5) et le calcul par nuit (R6) | Modifiée | Ajustement des bornes de dates pour inclure la haute saison correctement | 15 tests R5 + 7 tests R6 : 0 échec | `6236bec` |
| 3 | 15h10 | Claude (Sonnet) | Vérification logique du séjour minimal (R7) quand la nuit haute tombe en milieu de séjour | Gardée | Aucune sur la logique, ajout de commentaires simples | 4 tests R7 : 0 échec (arrivée le 14 juillet inclut la nuit du 15) | `8be2421` |
| 4 | 16h30 | GitHub Copilot | Génération du code répétitif pour l'annulation logique et la route de réservation transactionnelle | Modifiée | Conservation du statut `ANNULEE` et raccord du formulaire à la route | 25 tests annulation + 10 tests réservation : 0 échec | `aabb701` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Copilot avait mis une borne exclusive sur la haute saison, ce qui faussait la nuit du 15 juillet ; je l'ai repéré en lançant les tests sur les dates limites.
2. Une chose comprise grâce à elle : Mieux structurer une annulation logique en gardant l'historique en base (`ANNULEE`) plutôt que de supprimer la ligne.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R7 (séjour minimal), car il suffit de vérifier si au moins une nuit du séjour tombe en haute saison.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [] Je peux expliquer l'ensemble du code livré.
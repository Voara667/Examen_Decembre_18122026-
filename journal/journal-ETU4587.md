# Journal de bord individuel

**Nom et prénom :** ANDRIANTSITOHAINA Voaratiana Mamode
**Numéro étudiant :** ETU4587
**Binôme avec :** RANJOHANJATO Samuel Fortunat (ETU3889)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 13h30 | 1 | Validation des dates (R1) | `756a439` | | Essais pas encore effectués |
| 2 | 18/12 13h40 | 1 | Durée, adulte, capacité et bungalow (R3, R4) | `ale4065` | 12 tests (1A-1 et 1A-2) : 0 échec | covre bien chaque date  |
| 3 | 18/12 14h40 | 1 | Clôture du niveau 1  | `36d2fd8`| 15 essais HTTP : 0 échec | Route raccordée à Validation::controler ; NOTES.md complété ; commit à faire |
| 4 | 18/12 15h00 | 2 | Saisons de tarification (R5), méthodes `coefficientSaison` et `estHauteSaison` | `6236bec` | 15 tests : 0 échec | Bornes des saisons et prédicat haute saison vérifiés |
| 5 | 18/12 15h05 | 2 | Prix d'une nuit et nuits tarifées (R6) | `c6be4cc` | 7 tests : 0 échec | |
| 6 | 18/12 15h12 | 2 | Séjour minimal (R7) | `8be2421 `| 4 tests : 0 échec | L'arrivée le 14 juillet compte la nuit haute du 15 |
| 7 | 18/12 16h12 | 2 | Vérifications partielles de fin de niveau | `a7a8ace` | 3 tests R7 et 9 calculs de nuits/sous-totaux : 0 échec | Classes de B absentes ; relecture et clôture en attente |
| 8 | 18/12 16h35 | 3 | Pénalité d'annulation et annulation logique (3A-1, 3A-2a) | `32433bf` | 25 tests : 0 échec | NOTES complétées ; réservation conservée en statut ANNULEE ; hash à ajouter après le commit |
| 9 | 18/12 16h43 | 3 | Route d'annulation (3A-2b) et réservation transactionnelle (3B-1a) | *(à compléter après commit)* | 10 tests de réservation : 0 échec ; syntaxe PHP vérifiée | Formulaire raccordé à la route ; réponse à la Question 6 ajoutée dans NOTES.md |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---| 
| 1 | | La route POST /devis n'appelait pas Validation::controler, donc les refus de durée, d'adulte et de capacité manquaient ; raccord fait et 15 essais repassés. | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |

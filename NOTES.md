# Notes du binôme

**Binôme :** ANDRIANTSITOHAINA Voaratiana Mamode (A) et RANJOHANJATO Samuel Fortunat (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Tarif` : calcule les coefficients saisonniers, les prix par nuit avec le week-end, le détail tarifé des nuits et la durée minimale (R5 à R7).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Ylang du 14 au 16 janvier, puis arrivée le 16 janvier | Accepter : le jour du départ n'est pas une nuit commune. | POST /devis : « Demande acceptable » |
| 2 | R1 | 30 février 2027 → 4 mars 2027 | Refuser avec le message « date invalide » seul. | POST /devis avec une date invalide : refus affiché. |
| 3 | R9–R10 | Client fidèle, séjour de 5 nuits avec une nuit en haute saison (exemple E) | La fidélité est non applicable en haute saison; aucune remise ne s'applique dans cet exemple. | À tester : exemple E, remise attendue « aucune ». |
| 4 | R11 | Séjour de 14 nuits (exemple F) | Taxer au maximum 7 nuits, soit 28 000 Ar pour 2 adultes. | À tester : exemple F, taxe attendue 28 000 Ar. |
| 5 | R10 | Client fidèle avec un séjour de 7 nuits (exemple C) | Retenir la remise de longue durée à 10 %, plus forte que la fidélité à 8 %; ne pas les cumuler. | À tester : exemple C, remise attendue 10 % (133 200 Ar). |
| 6 | R7 | 24 → 27 décembre 2027 (3 nuits) | Refuser : au moins une nuit est dans la période des fêtes, minimum 5 nuits. | Test PHP : minimum 5, refus « Séjour minimal : 5 nuits ». |
| 7 | R7 | 14 → 16 juillet 2027 (2 nuits) | Refuser : la nuit du 15 juillet est de haute saison, minimum 3 nuits. | Test PHP : minimum 3, refus « Séjour minimal : 3 nuits ». |
| 8 | R7 | 20 → 23 décembre 2027 (3 nuits) | Accepter : minimum 3 nuits en haute saison, durée exactement 3 nuits. | Test PHP : minimum 3, aucun refus. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | 0 % à partir de 28 jours |
| 7 à 13 jours | 30 % | 30 % de 14 à 27 jours |
| 2 à 6 jours | 70 % | 70 % de 4 à 13 jours |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | 100 % de 0 à 3 jours, ou arrivée dépassée |

## Réponses aux questions

### Question 1 — chevauchement des séjours

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non : le premier séjour finit le jour où le second commence. |
| 10 → 14 janvier | 13 → 15 janvier | Oui : les deux séjours ont la nuit du 13 en commun. |
| 10 → 20 janvier | 12 → 13 janvier | Oui : la nuit du 12 est commune aux deux séjours. |
| 10 → 12 janvier | 10 → 12 janvier | Oui : les deux séjours ont les nuits du 10 et du 11 en commun. |

Un séjour va de son arrivée incluse à son départ exclu. La condition est : `arrivee1 < depart2 ET depart1 > arrivee2`. Les deux comparaisons sont strictes : une arrivée le jour d'un départ ne partage pas de nuit avec le séjour précédent.

### Question 2 — arrivée le jour d'un départ

Le jour du départ, le bungalow est libéré après la dernière nuit. Un nouveau client peut donc arriver ce même jour, sans partager une nuit avec le précédent.
Par exemple, le premier client part le matin du 16 janvier et le personnel peut nettoyer le bungalow dans la journée avant l'arrivée du nouveau client.
Le premier client a dormi la nuit du 15 ; le second dormira celle du 16.

### Question 3 — remise non cumulable ou non applicable

Dans l'exemple C, la fidélité pourrait s'appliquer, mais la remise de longue durée est plus forte : on garde seulement 10 %.
Les deux remises sont donc possibles, mais elles ne se cumulent pas.
Dans l'exemple E, une nuit est en haute saison : la remise de fidélité n'est pas applicable.
Il n'y a donc aucune remise à choisir.

### Question 4 — taxe limitée à sept nuits

La taxe est de 2 000 Ar par adulte et par nuit, mais elle ne compte que les sept premières nuits.
Pour deux adultes, cela fait 2 000 × 2 × 7 = 28 000 Ar.
Même si le séjour dure 14 nuits, les nuits suivantes ne sont pas taxées.

### Question 5 — pénalité selon la saison de l'arrivée

Pour une arrivée le 14 juillet, 13 jours avant se trouve dans le palier 7 à 13 jours : la pénalité est de 30 %.
Pour une arrivée le 15 juillet, seule la nuit d'arrivée est en haute saison : les seuils doublent.
13 jours avant tombe alors dans le palier 4 à 13 jours, soit une pénalité de 70 %.

### Question 6 — pourquoi ne pas supprimer une réservation

Un `DELETE` ferait disparaître la trace de la réservation : le client, les dates et son statut d'annulation.
Il ferait aussi perdre les montants comptables enregistrés, comme le net, la somme versée, la pénalité et le remboursement.
Garder la ligne permet de consulter l'historique et de justifier les opérations.

### Question 7 — double réservation et BEGIN IMMEDIATE

Sans verrou, la connexion 1 vérifie que le bungalow est libre.
Avant qu'elle insère sa réservation, la connexion 2 fait la même vérification et voit aussi le bungalow libre.
La connexion 2 insère, puis la connexion 1 insère à son tour : deux réservations se chevauchent.
Avec `BEGIN IMMEDIATE`, la connexion 1 réserve le droit d'écriture avant de vérifier la disponibilité.
La connexion 2 ne peut pas commencer sa transaction d'écriture pendant ce temps.
Après le `COMMIT` de la connexion 1, la connexion 2 revérifie les dates.
Elle voit alors le bungalow occupé et refuse la deuxième réservation.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Une arrivée le jour du départ d'une réservation | Libre : le jour du départ n'est pas une nuit du séjour précédent. | À tester : Ylang du 16 au 18 janvier 2027, après le départ le 16 janvier. |
| 2 | R1 | Une date impossible comme le 30 février 2027 | Refuser la demande avec le message « date invalide ». | À tester par une requête POST, car le champ date du navigateur ne permet pas de saisir le 30 février. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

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

On peut accueillir un nouveau client le jour où le précédent part, car ils ne partagent aucune nuit.
Par exemple, le premier client quitte le bungalow le matin du 16 janvier.
Le personnel peut nettoyer le bungalow dans la journée, puis le nouveau client arrive le 16 janvier.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

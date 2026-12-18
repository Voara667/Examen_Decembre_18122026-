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

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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

2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

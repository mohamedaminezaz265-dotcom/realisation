
# MLD - Projet WorldGuide

## 1. Présentation

Le MLD représente la structure logique des données du projet WorldGuide sous forme de tables relationnelles.

## 2. Les tables

### PROGRAMME
- id_programme (PK)

### DESTINATION
- id_destination (PK)
- nom
- image
- description
- id_programme (FK)

### JOUR
- id_jour (PK)
- titre
- description
- id_programme (FK)

### FEATURE
- id_feature (PK)
- nom
- description

### REVIEW
- id_review (PK)
- nom
- pays
- commentaire

## 3. Les clés

### Clés primaires (PK)

- PROGRAMME : id_programme
- DESTINATION : id_destination
- JOUR : id_jour
- FEATURE : id_feature
- REVIEW : id_review

### Clés étrangères (FK)

- DESTINATION.id_programme référence PROGRAMME.id_programme.
- JOUR.id_programme référence PROGRAMME.id_programme.


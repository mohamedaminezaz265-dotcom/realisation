
# MCD - Projet WorldGuide

## 1. Présentation du projet

WorldGuide est un site web touristique qui permet aux visiteurs de découvrir différentes destinations dans le monde et de consulter un programme touristique.

## 2. Identification des entités

### Entité : DESTINATION

- #id_destination
- nom
- image
- description

### Entité : PROGRAMME

- #id_programme

### Entité : JOUR

- #id_jour
- titre
- description

### Entité : FEATURE

- #id_feature
- nom
- description

### Entité : REVIEW

- #id_review
- nom
- pays
- commentaire

## 3. Identification des associations

### Association : BÉNÉFICIER

Relie les entités DESTINATION et PROGRAMME.

Cardinalités :

- DESTINATION : (1,1)
- PROGRAMME : (1,N)

### Association : CONTENIR

Relie les entités PROGRAMME et JOUR.

Cardinalités :

- PROGRAMME : (3,3)
- JOUR : (1,1)


## 4. Les relations du MCD

### Relation 1 : BÉNÉFICIER

Entités concernées : DESTINATION et PROGRAMME.

- DESTINATION : (1,1)
- PROGRAMME : (1,N)

Chaque destination utilise un seul programme touristique. Un programme peut être utilisé par plusieurs destinations.

### Relation 2 : CONTENIR

Entités concernées : PROGRAMME et JOUR.

- PROGRAMME : (3,3)
- JOUR : (1,1)

Chaque programme contient exactement trois jours. Chaque jour appartient à un seul programme.

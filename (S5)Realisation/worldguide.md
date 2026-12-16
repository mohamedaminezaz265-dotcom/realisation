Table : COUNTRY
---------------
id_country (PK)
nom_country

Table : DESTINATION
-------------------
id_destination (PK)
nom
image
description
id_country (FK)

Table : INTEREST
----------------
id_interest (PK)
nom_interest

Table : DESTINATION_INTEREST
----------------------------
id_destination (PK, FK)
id_interest (PK, FK)

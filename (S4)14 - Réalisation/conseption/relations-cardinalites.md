# Relations et cardinalités — WorldGuide

| Entité A | Cardinalité A | Verbe métier | Cardinalité B | Entité B | Règle de gestion |
|---|---|---|---|---|---|
| COUNTRY | (0,N) | possède | (1,1) | DESTINATION | Un pays peut posséder zéro ou plusieurs destinations. Une destination appartient à un seul pays. |
| DESTINATION | (1,N) | propose | (0,N) | INTEREST | Une destination propose un ou plusieurs centres d'intérêt. Un centre d'intérêt peut être proposé par zéro ou plusieurs destinations. |

## Types de relations

- **POSSEDE :** relation 1–N.
- **PROPOSE :** relation N–N.

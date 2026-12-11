# Modèle de données

```mermaid
erDiagram
    utilisateurs ||--o{ commandes : saisit
    clients ||--o{ commandes : passe
    categories ||--o{ produits : contient
    commandes ||--|{ lignes_commande : comprend
    produits ||--o{ lignes_commande : concerne

    utilisateurs {
        INTEGER id PK
        TEXT nom
        TEXT email UK
        TEXT mot_de_passe_hash
        TEXT role
        TEXT cree_le
    }
    clients {
        INTEGER id PK
        TEXT nom
        TEXT telephone
        TEXT email
        TEXT adresse
        TEXT cree_le
        TEXT supprime_le
    }
    categories {
        INTEGER id PK
        TEXT nom UK
    }
    produits {
        INTEGER id PK
        INTEGER categorie_id FK
        TEXT nom
        INTEGER prix
        INTEGER stock
        TEXT supprime_le
    }
    commandes {
        INTEGER id PK
        INTEGER client_id FK
        INTEGER utilisateur_id FK
        TEXT statut
        TEXT cree_le
    }
    lignes_commande {
        INTEGER id PK
        INTEGER commande_id FK
        INTEGER produit_id FK
        INTEGER quantite
        INTEGER prix_unitaire
    }
```

## Correspondance avec le cahier des charges
| Entité | Table |
|---|---|
| User | `utilisateurs` |
| Customer | `clients` |
| Category | `categories` |
| Product | `produits` |
| Order | `commandes` |
| OrderLine | `lignes_commande` |
| AuditLog | `journal_audit` |
| OrderStatusHistory | `historique_statuts_commande` |
| UserPreference | `preferences_utilisateur` |

## Contraintes
- Obligatoires : tous les champs sauf `telephone`, `email` et `adresse` du client, et `supprime_le`
- `role` : `utilisateur`, `gestionnaire` ou `administrateur` (défaut : `utilisateur`)
- `statut` : `en_cours`, `payee` ou `annulee` (défaut : `en_cours`)
- `prix`, `prix_unitaire`, `stock` : supérieurs ou égaux à 0
- `quantite` : supérieure à 0
- Clés étrangères : suppression refusée si des données liées existent
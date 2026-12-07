# Papeterie

Application de gestion d’une papeterie construite avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP 8.3 ou supérieur avec `pdo_sqlite` activé
- Composer 2

## Installation et lancement

Depuis la racine du dépôt :

```bash
composer install
php -S localhost:8080 -t public
```

Ouvrir ensuite [http://localhost:8080](http://localhost:8080). Si le port 8080 est pris, choisir un autre, par exemple `8081`, et utiliser le même numéro dans l’adresse. Arrêter le serveur avec `Ctrl+C`.

Au premier démarrage, l’application exécute `database/schema.sql` et `database/seed.sql`. Le fichier local `database/papeterie.sqlite` est créé automatiquement; ne pas le versionner.

## Routes présentes

| Adresse | Fonction |
|---|---|
| `/` | Accueil et navigation |
| `/clients` | Liste, recherche, tri et pagination des clients |
| `/clients/nouveau` | Formulaire de création |
| `/clients/{id}` | Fiche détaillée |
| `/clients/{id}/modifier` | Modification |
| `/produits` | Liste filtrable et triable des produits |
| `/commandes` | Liste et totaux des commandes |

Les clients sont supprimés logiquement pour préserver les commandes historiques. Les mutations de client sont protégées contre les requêtes CSRF; l’authentification et l’autorisation par rôle restent à raccorder avec le travail de Tiavina avant un usage réel.

## Organisation

- `public/` : point d’entrée HTTP et styles
- `app/controllers/` : traitement des routes
- `app/models/` : accès aux données
- `app/views/` : pages HTML
- `database/` : schéma et données de démonstration
- `docs/` : modèle, recherche, maquettes et suivi

## Travail en binôme

Garder `main` stable, partir de `develop`, travailler sur une branche par fonctionnalité, faire des commits courts (`ajout: ...`, `correction: ...`) et demander une relecture avant fusion. Ne jamais committer `vendor/` ni la base SQLite locale.

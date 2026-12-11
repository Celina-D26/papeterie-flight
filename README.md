# Papeterie

Application web de gestion d’une petite papeterie à Antananarivo, construite avec PHP 8.3, FlightPHP et SQLite.

## Installation et lancement

Prérequis : PHP avec `pdo_sqlite`, Composer 2.

```bash
composer install
```

Si le port 8080 est pris, choisir un autre, par exemple `8081`, et utiliser le même numéro dans l’adresse. Arrêter le serveur avec `Ctrl+C`.

Avant de lancer le serveur, copiez `.env.example` vers `.env` à la racine du projet (à côté de `composer.json`), puis remplacez la valeur de `PAPETERIE_CODE_ENTREPRISE` par le code partagé de l’entreprise :

```bash
cp .env.example .env
# Modifier PAPETERIE_CODE_ENTREPRISE dans .env
php -S localhost:8080 -t public public/index.php
```

Ouvrir ensuite [http://localhost:8080](http://localhost:8080).

Le fichier `.env` est chargé au démarrage et ignoré par Git. Choisissez un code difficile à deviner et communiquez-le uniquement aux membres concernés. Sans valeur configurée, l’inscription reste bloquée. Chaque nouveau navigateur doit saisir le code avant d'accéder au formulaire ; les inscriptions créent toujours un compte `utilisateur`.

Avec XAMPP/Apache, placer le projet sous `htdocs`, vérifier que `mod_rewrite` est activé et autoriser les fichiers `.htaccess`. Le fichier `public/.htaccess` redirige les URL Flight comme `/clients` vers le point d’entrée.

Au démarrage, `database/schema.sql` crée les tables si elles n’existent pas. `database/seed.sql` (clients, produits et commandes de démonstration) n’est ajouté que si la base est vide. La base `database/papeterie.sqlite` est créée automatiquement. Elle est **committée** pour que le binôme partage les mêmes comptes et données : après chaque séance, committer ce fichier et faire `git pull` avant de lancer le serveur. Ne pas modifier la base en même temps que le binôme (un fichier binaire ne se fusionne pas : en cas de conflit, garder une version). Pour repartir de zéro, supprimer ce fichier.

Comptes locaux de démonstration (mot de passe `PapeterieDemo!2026`) :

| Rôle | E-mail |
|---|---|
| Utilisateur | `utilisateur@papeterie.test` |
| Gestionnaire | `gestionnaire@papeterie.test` |
| Administrateur | `admin@papeterie.test` |

Le code de l'entreprise n'est **pas** écrit dans le dépôt : il se trouve dans le fichier `.env` local de chaque membre (voir « Installation et lancement ») et se communique de vive voix ou par message privé.

## Sécurité du compte et traçabilité (niveau 3, partie 1)

### Méthode d'envoi des e-mails : simulée

Aucun serveur d'e-mail n'est configuré. Chaque « e-mail » est écrit dans `database/emails.log` (une ligne JSON par message, fichier local à ne pas committer) et lisible dans l'application, une fois connecté, sur `/boite-mail`. C'est le même mécanisme pour la vérification de l'adresse et le mot de passe oublié.

Variables facultatives dans `.env` :

| Variable | Effet |
|---|---|
| `PAPETERIE_URL` | Adresse du site utilisée dans les liens des e-mails (sinon déduite de la requête), par exemple `http://localhost:8080` |
| `PAPETERIE_DUREE_CODE` | Durée du code « mot de passe oublié » en secondes (défaut 900) |
| `PAPETERIE_ENV=production` | Le code de réinitialisation n'est plus affiché à l'écran et `/boite-mail` est désactivée |

### Mot de passe oublié (`/mot-de-passe-oublie`)

1. Après une connexion refusée, le lien rouge « Mot de passe oublié ? » apparaît sous le champ du mot de passe.
2. On saisit son e-mail et on clique sur « Générer le code ». En mode démonstration, le code s'affiche avec un bouton « copier ».
3. On colle le code et on clique sur « Vérifier le code » ; si le code est bon, on saisit le nouveau mot de passe.

Règles : code aléatoire de 32 caractères, stocké haché (SHA-256), valable **15 minutes** par défaut (`DUREE_CODE` dans `app/controllers/AuthController.php` ; `PAPETERIE_DUREE_CODE` dans `.env` la remplace, par exemple 10 secondes pour montrer l'expiration), usage unique, un seul code valable à la fois, même réponse que l'adresse existe ou non, 3 demandes maximum par adresse toutes les 15 minutes, 5 saisies de code erronées maximum.

### Vérification de l'adresse e-mail

À l'inscription, un lien valable 24 h (usage unique, jeton haché) est « envoyé ». Tant que l'adresse n'est pas vérifiée, la personne peut consulter mais pas créer, modifier ni supprimer ; un bandeau et la page `/verification-email` permettent de renvoyer le lien (une fois par minute). Changer d'adresse dans le profil envoie un lien à la **nouvelle** adresse ; l'ancienne reste utilisée jusqu'à la confirmation, et le changement peut être annulé. Les comptes de démonstration et les comptes créés avant cette fonction sont déjà vérifiés : pour voir le blocage, créez un nouveau compte.

### Journal des actions sensibles (`/admin/journal`, administrateur)

Liste paginée (15 lignes) filtrable par action, utilisateur et période. Actions enregistrées : connexion échouée ou bloquée, suppression logique d'un client ou d'un produit, suppression définitive d'une catégorie, changement de rôle, changement ou réinitialisation de mot de passe, changement de statut d'une commande. Aucun mot de passe, code ou jeton n'est écrit dans le journal.

### Historique des statuts d'une commande

Le détail d'une commande (`/commandes/{id}`) affiche son historique chronologique. Transitions autorisées, contrôlées côté serveur : `en_cours` vers `payee` ou `annulee` (gestionnaire uniquement) ; `payee` et `annulee` sont finales. Une transition interdite renvoie 409, un rôle non autorisé 403.

### Démonstration en 5 minutes

1. Créer un compte (code de l'entreprise), observer le bandeau « adresse non vérifiée », essayer `/clients/nouveau` (refusé), puis ouvrir `/boite-mail` et cliquer le lien : l'accès est débloqué.
2. Se déconnecter, saisir un mauvais mot de passe, cliquer « Mot de passe oublié ? » et suivre les 3 étapes.
3. Avec `admin@papeterie.test`, ouvrir `/admin/journal` : les actions précédentes y figurent ; avec `gestionnaire@papeterie.test`, le même écran renvoie « Accès interdit ».
4. Avec `gestionnaire@papeterie.test`, marquer une commande comme payée et lire son historique.

## Écrans et routes

| Route | Fonction |
|---|---|
| `/connexion`, `/inscription` | Authentification ; le formulaire d’inscription est précédé du code d’entreprise (`PAPETERIE_CODE_ENTREPRISE`) |
| `/mot-de-passe-oublie` | Réinitialisation du mot de passe en 3 étapes (code, vérification, nouveau mot de passe) |
| `/verification-email`, `/verification-email/{jeton}` | État de la vérification et renvoi du lien ; page ouverte depuis le lien reçu (publique) |
| `/boite-mail` | E-mails simulés envoyés à la personne connectée (désactivée avec `PAPETERIE_ENV=production`) |
| `/admin/journal` | Journal des actions sensibles, paginé et filtrable (administrateur uniquement) |
| `/`, `/produits` | Catalogue public avec recherche, filtres, tri, pagination et liens vers les fiches |
| `/tableau-de-bord` | Tableau de bord protégé (gestionnaire et utilisateur; l’utilisateur ne voit que ses commandes), page simple pour l’administrateur |
| `/clients` | Recherche, filtre d’activité, tri et pagination |
| `/clients/nouveau`, `/clients/{id}`, `/clients/{id}/modifier` | Créer, consulter et modifier une fiche client |
| `/produits/{id}` | Fiche produit publique ; le lien de commande mène à la connexion puis revient au formulaire réservé aux employés |
| `/produits/nouveau`, `/produits/{id}/modifier` | Gestion du catalogue par le gestionnaire |
| `/categories` | Gestion des catégories par le gestionnaire |
| `/commandes` | Recherche, filtres, pagination et suivi des statuts |
| `/commandes/nouvelle`, `/commandes/{id}` | Saisir une commande, consulter ses lignes, son total et l'historique de ses statuts |
| `/profil`, `/profil/mot-de-passe` | Modifier les coordonnées, puis changer le mot de passe (l’ancien est demandé) |
| `/administration/comptes` | Attribuer les rôles (administrateur uniquement) |

Le catalogue et les fiches produit sont publics. La commande reste réservée aux employés connectés, qui choisissent un client enregistré. Le rôle détermine les pages d'administration : `gestionnaire@papeterie.test` ouvre le tableau de bord et peut gérer le catalogue; `utilisateur@papeterie.test` peut gérer les fiches clients et saisir ses commandes; `admin@papeterie.test` gère les rôles. Les trois comptes de démonstration utilisent le mot de passe `PapeterieDemo!2026`.

Le mot de passe doit avoir au moins 8 caractères, avec une lettre et un chiffre. Les rôles sont contrôlés côté serveur sur chaque route. Une inscription publique crée toujours un compte `utilisateur`. La suppression des clients et produits est logique (réservée au gestionnaire, sans corbeille ni restauration; chaque suppression est enregistrée dans le journal d’audit, y compris la suppression définitive d’une catégorie); la commande garde le prix unitaire enregistré lors de la vente. La création d’une commande valide et décrémente le stock dans une transaction; l’annulation remet les quantités en stock. Les formulaires de modification utilisent un jeton CSRF.

## Tests

```bash
php tests/run.php      # modèles, sécurité, jetons, journal, corbeille, préférences, base recréée de zéro (148 vérifications)
php tests/droits.php   # droits de chaque route pour les 4 profils, sur un vrai serveur et une base jetable (246 contrôles)
```

`tests/droits.php` lit `app/config/routes.php` : si une route est ajoutée sans être déclarée dans sa matrice, le test échoue. Il crée sa propre base à partir de `schema.sql` et `seed.sql` (variable `PAPETERIE_BASE`) et ne touche jamais à `database/papeterie.sqlite`.

Les scénarios de recette de l’interface sont décrits dans `docs/recherche-celina.md` et `docs/recherche/Tiavina.md`.

## État du projet : ce qui est terminé et ce qui ne l'est pas

| Fonction | État | Remarque |
|---|---|---|
| Niveau 2 : clients, produits, commandes, tableau de bord, profil | Terminé | |
| Mot de passe oublié | Terminé (démonstration) | Le code s'affiche à l'écran car l'e-mail est simulé ; ne pas utiliser tel quel en production |
| Vérification de l'adresse e-mail | Terminé (démonstration) | Aucun vrai serveur d'envoi |
| Journal des actions sensibles | Terminé | Écriture seule depuis l'application, mais non protégé contre une modification directe de la base |
| Historique des statuts de commande | Terminé | |
| Corbeille et restauration | Terminé | Clients et produits seulement ; les catégories se suppriment définitivement ; pas de vidage automatique (choix assumé) |
| Alertes du tableau de bord | Terminé | Seuil de stock fixe (10) et retard fixe (3 jours), pas de réglage par produit |
| Préférences (langue, notifications) | Partiel | Français et anglais pour le menu, le tableau de bord, les alertes, les statuts et le profil ; le reste des pages et les messages d'erreur du serveur restent en français |
| Perte de connexion | Terminé pour 3 formulaires | Création et modification de client et de produit, saisie de commande ; les autres formulaires gardent l'envoi normal |
| Envoi réel d'e-mails | Non fait | Choix du binôme : envoi simulé dans `database/emails.log` |
| Limite des tentatives par adresse IP | Non fait | La limite existe par session (connexion) et par adresse e-mail (mot de passe oublié) |
| Test sur téléphone | À faire | Mise en page adaptable prévue (CSS), parcours non relus sur un vrai téléphone |

## Structure

- `public/` : point d’entrée FlightPHP (`index.php`), `style.css` et `app.js`
- `app/controllers/` : actions des routes
- `app/models/` : accès PDO aux entités
- `app/views/` : écrans HTML; `partials/` contient l’en-tête, le pied, la pagination et la boîte de suppression
- `app/config/routes.php` : toutes les routes (adresse, rôles autorisés, contrôleur)
- `app/helpers.php` : petites fonctions d’affichage (`e()`, `prix()`, dates, badges)
- `app/middlewares/` : jeton CSRF, connexion obligatoire, contrôle des rôles et de la vérification de l'e-mail
- `app/mail.php` : envoi simulé des e-mails (`database/emails.log`) ; `app/journal.php` : fonction `journaliser()`
- `tests/run.php` : tests automatiques
- `database/` : schéma et données locales de démonstration
- `docs/` : modèle, recherche, maquettes, rôles et suivi du binôme

## Travail en binôme

`main` reste stable. Partir de `develop`, utiliser une branche par fonctionnalité, faire de petits commits (`ajout: ...`, `correction: ...`) et faire relire les changements par l’autre membre avant fusion. Ne pas committer `vendor/`. La base `database/papeterie.sqlite` est committée (voir plus haut).

# Maquettes et correspondance avec les écrans

Les dix PNG ci-dessous sont les références visuelles desktop fournies pour l’application. Ils sont tous au format 1440 × 1000. La feuille `public/style.css` reprend leur fond ivoire, leur encre vert nuit, l’accent vert, le menu latéral, les cartes, les tableaux aérés, les badges et les états de focus. Les vues partagent `app/views/partials/entete.php` (menu, barre du haut, fil d’Ariane) et `pied.php`; les pages sans menu utilisent `entete_simple.php`.

| PNG | Écran | Route | Comportement relié |
|---|---|---|---|
| [01-connexion.png](maquettes/01-connexion.png) | Connexion | `/connexion` | Session, erreur générique, limitation des tentatives, lien de récupération indisponible sans service e-mail |
| [02-inscription.png](maquettes/02-inscription.png) | Inscription | `/inscription` | Code d'entreprise demandé avant le formulaire ; nom, e-mail et mot de passe (8 caractères, une lettre et un chiffre), sans confirmation selon le choix ergonomique du binôme ; rôle `utilisateur` attribué côté serveur |
| [03-tableau-de-bord.png](maquettes/03-tableau-de-bord.png) | Tableau de bord | `/` | Visible au gestionnaire et à l’utilisateur (qui ne voit que ses commandes); indicateurs, période, graphique des commandes et commandes récentes |
| [04-clients-liste.png](maquettes/04-clients-liste.png) | Liste clients | `/clients` | Recherche, filtre d’activité, tri, pagination et état vide |
| [05-client-detail.png](maquettes/05-client-detail.png) | Fiche client | `/clients/{id}` | Coordonnées et commandes récentes; identifiant absent renvoie la page 404 |
| [06-client-formulaire.png](maquettes/06-client-formulaire.png) | Création/édition client | `/clients/nouveau`, `/clients/{id}/modifier` | Validation serveur, messages près des champs, conservation de la saisie; boîte de dialogue de confirmation avant la suppression (gestionnaire) |
| [07-produits-liste.png](maquettes/07-produits-liste.png) | Liste produits | `/produits` | Recherche, catégorie, stock, tri, pagination et alerte de stock bas (moins de 10 unités), badges En stock / Stock moyen / Stock bas; écriture réservée au gestionnaire |
| [08-commandes-liste.png](maquettes/08-commandes-liste.png) | Liste commandes | `/commandes` | Recherche, période (7, 30 ou 90 jours), statut, client, nombre de lignes, totaux et pagination |
| [09-profil.png](maquettes/09-profil.png) | Profil | `/profil` | Deux blocs séparés : informations personnelles (rôle en lecture seule) et changement de mot de passe (ancien mot de passe requis) |
| [10-404.png](maquettes/10-404.png) | Introuvable | route inconnue ou identifiant absent | Statut 404, explication et retour à l’accueil |

## Système visuel appliqué

- Fond ivoire (`--paper`) et surfaces claires (`--surface`), texte sombre (`--ink`), vert profond (`--green`) et terre cuite réservée aux actions dangereuses.
- Menu latéral selon le rôle, état actif explicite, en-tête avec titre, utilisateur et déconnexion.
- Boutons, formulaires, badges, tableaux, alertes, listes vides et pagination réutilisent les mêmes règles.
- Les erreurs et succès ont un libellé textuel et un rôle ARIA; le focus clavier est visible et le tableau peut défiler sur un petit écran.
- Les informations fictives restent uniquement des données de démonstration. Les rôles et actions autorisées sont définis dans `Flightphp-Avancement-20260712.md`.

Les PNG montrent des exemples remplis afin de représenter la hiérarchie souhaitée. L’application affiche plutôt des données SQLite réelles et un état vide explicite lorsque la base ne contient pas encore de commandes.

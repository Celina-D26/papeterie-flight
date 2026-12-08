# Fonctionnalités et rôles — état actuel

Ce document décrit le fonctionnement actuel de l'application après la mise en place du catalogue public et du parcours de commande interne.

## 1. But de l'application

Papeterie est une application de gestion interne d'une petite papeterie à Antananarivo. Elle suit les clients, les produits, les commandes et les comptes du personnel.

> **Vocabulaire important :** un compte `utilisateur` est un membre du personnel (employé) qui utilise l'application. Ce n'est pas le client de la papeterie. Les clients commerciaux sont enregistrés séparément dans la table `clients`. Les noms de tables et colonnes restent conformes à `docs/modele.md`.

## 2. Fonctionnalités déjà implémentées

| Domaine | Fonctions présentes |
|---|---|
| Comptes et connexion | Connexion/déconnexion ; inscription précédée d'un code d'entreprise configuré côté serveur ; hachage des mots de passe, limitation des essais, session, messages d'erreur génériques et jetons CSRF. Avec le code, l'inscription crée un compte `utilisateur` et ouvre sa session. |
| Rôles | Trois rôles en base : `administrateur`, `gestionnaire`, `utilisateur`. Les pages et actions sont protégées côté serveur. L'administrateur peut attribuer les rôles dans l'administration des comptes. |
| Clients | Liste avec recherche, tri, filtres et pagination ; fiche avec commandes liées ; création, modification, validation, suppression logique et confirmation. |
| Produits et catégories | Liste produits avec recherche, filtres catégorie/stock, tri, pagination et indicateur de stock bas ; création, modification et suppression logique réservées au gestionnaire ; gestion des catégories par le gestionnaire. |
| Commandes | Création multi-articles, vérification du stock, calcul du total et prix unitaire conservé dans les lignes ; liste filtrable/paginée ; fiche commande ; gestionnaire peut marquer payé ou annuler. L'annulation remet le stock. |
| Tableau de bord | Gestionnaire : indicateurs métier et commandes globales. Utilisateur : tableau de bord et commandes limitées aux siennes. |
| Profil | Modification du nom et de l'adresse e-mail ; changement de mot de passe après vérification de l'ancien. Le rôle est affiché sans pouvoir être modifié depuis le profil. |
| Navigation et retours | Menu selon le rôle, fil d'Ariane, états vides, alertes, confirmations de suppression et page 404. |
| Présentation | Identité visuelle ivoire/vert, adaptations CSS de largeur, maquettes PNG desktop et utilitaires JavaScript (validation visuelle, affichage/masquage du mot de passe, ajout de lignes de commande). |

Le détail des routes se trouve dans `README.md` et `app/config/routes.php`. La récupération de mot de passe affiche une information, mais n'envoie pas d'e-mail car aucun fournisseur d'envoi n'est configuré.

## 3. Rôles et droits actuels

| Action | Visiteur non connecté | Utilisateur (employé) | Gestionnaire | Administrateur |
|---|---:|---:|---:|---:|
| Accéder à l'inscription (code d'entreprise requis) et se connecter | Oui | Oui | Oui | Oui |
| Voir le catalogue et les fiches produit | Oui | Oui | Oui | Oui |
| Commander depuis une fiche produit | Après connexion, si compte employé | Oui | Oui | Non |
| Accéder au tableau de bord | Non | Oui, ses commandes | Oui, données globales | Page simple, pas le tableau métier |
| Consulter/créer/modifier des clients | Non | Oui | Oui | Non |
| Supprimer un client | Non | Non | Oui | Non |
| Créer/modifier/retirer un produit ou gérer catégories | Non | Non | Oui | Non |
| Créer une commande | Non | Oui | Oui | Non |
| Voir les commandes | Non | Ses propres commandes | Toutes les commandes | Non |
| Marquer une commande payée ou l'annuler | Non | Non | Oui | Non |
| Gérer les comptes et attribuer des rôles | Non | Non | Non | Oui |
| Modifier son profil et son mot de passe | Non | Oui | Oui | Oui |

Le rôle `utilisateur` est attribué lors d'une inscription après validation du code d'entreprise partagé, configuré dans `.env` via `PAPETERIE_CODE_ENTREPRISE`. Les rôles privilégiés ne peuvent être attribués que par l'administration des comptes. Le code est une barrière commune, pas une identité personnelle : il ne remplace pas la connexion. Les droits ci-dessus sont les règles codées aujourd'hui ; le binôme doit encore les confirmer lors d'une recette navigateur.

## 4. Accès et parcours actuels

- `/` et `/produits` affichent le catalogue public. Les fiches `/produits/{id}` sont également publiques.
- La navigation vers une commande est réservée aux rôles employés (`utilisateur` et `gestionnaire`). Un visiteur est conduit à la connexion ; après connexion ou inscription, il revient au formulaire avec le produit choisi.
- `/tableau-de-bord` est protégé par connexion. Les comptes utilisateur et gestionnaire voient leur tableau de bord ; l'administrateur arrive sur une page simple.
- Les données de commande restent internes : un employé sélectionne un client commercial déjà enregistré.

## 5. Limites connues à garder visibles

- La réinitialisation du mot de passe par e-mail a été abandonnée par décision de Tiavina ; aucune fonction d'envoi n'est fournie.
- Toute personne connaissant le code partagé peut demander un compte employé `utilisateur` ; le code doit être communiqué et renouvelé avec prudence. Il ne prouve pas l'identité de chaque personne.
- Les tests automatisés couvrent principalement modèles SQLite et sécurité ; les parcours HTTP et la recette visuelle doivent être réalisés séparément.
- Le suivi d'avancement est dans `Flightphp-Avancement-20261208.md`.

# Fonctionnalités et rôles — état actuel

Ce document décrit l'application telle qu'elle existe dans le dépôt, avant la prochaine évolution de la page d'entrée. Il sert de vue de référence pour l'étape 1 et distingue les fonctions codées des objectifs à venir.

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
| Accéder au tableau de bord | Non | Oui, ses commandes | Oui, données globales | Page d'accueil simple, pas le tableau métier |
| Consulter/créer/modifier des clients | Non | Oui | Oui | Non |
| Supprimer un client | Non | Non | Oui | Non |
| Consulter les produits | Non | Oui | Oui | Non |
| Créer/modifier/retirer un produit ou gérer catégories | Non | Non | Oui | Non |
| Créer une commande | Non | Oui | Oui | Non |
| Voir les commandes | Non | Ses propres commandes | Toutes les commandes | Non |
| Marquer une commande payée ou l'annuler | Non | Non | Oui | Non |
| Gérer les comptes et attribuer des rôles | Non | Non | Non | Oui |
| Modifier son profil et son mot de passe | Non | Oui | Oui | Oui |

Le rôle `utilisateur` est attribué lors d'une inscription après validation du code d'entreprise partagé, configuré dans `.env` via `PAPETERIE_CODE_ENTREPRISE`. Les rôles privilégiés ne peuvent être attribués que par l'administration des comptes. Le code est une barrière commune, pas une identité personnelle : il ne remplace pas la connexion. Les droits ci-dessus sont les règles codées aujourd'hui ; le binôme doit encore les confirmer lors d'une recette navigateur.

## 4. Accès actuel et prochaine étape souhaitée

### État actuel

- `/` demande une connexion. Après connexion, utilisateur et gestionnaire voient leur tableau de bord ; l'administrateur arrive sur une page simple.
- `/produits` demande un compte `utilisateur` ou `gestionnaire`.
- Une fiche publique de produit n'est pas encore proposée par les routes actuelles.
- Les visiteurs peuvent créer un compte, mais ne peuvent pas encore parcourir librement le catalogue ni commander.

### Évolution envisagée pour l'étape 2

Faire de la première page un catalogue consultable, avec une fiche par produit et un parcours vers la commande, plutôt que d'envoyer d'abord la personne vers la connexion.

Proposition de parcours à valider :

1. Le visiteur arrive sur un catalogue produits public.
2. Il ouvre une fiche produit et choisit « Commander ».
3. S'il n'est pas connecté, il s'inscrit/se connecte, puis revient au parcours de commande.
4. L'utilisateur connecté crée une commande pour un client enregistré ; le gestionnaire peut aussi gérer le catalogue et suivre les commandes.

Cette évolution demande de décider si la commande est réservée aux employés (cohérent avec les tables `clients` et `commandes` actuelles) ou si un client final doit pouvoir commander directement. Dans le premier cas, rendre le catalogue public est une vitrine ; la saisie de commande reste une action interne. Dans le second cas, il faudra définir comment identifier/créer le client, les données de contact requises et si le modèle des rôles change. Ce document ne présume pas de cette décision et aucun changement de code lié à cette étape 2 n'est fait ici.

## 5. Limites connues à garder visibles

- Le mot de passe oublié n'est pas opérationnel sans service e-mail.
- Toute personne connaissant le code partagé peut demander un compte employé `utilisateur` ; le code doit être communiqué et renouvelé avec prudence. Il ne prouve pas l'identité de chaque personne.
- La page d'entrée publique, la fiche produit publique et le retour au panier/parcours après authentification restent à concevoir pour l'étape 2.
- Les tests automatisés couvrent principalement modèles SQLite et sécurité ; les parcours HTTP et la recette visuelle doivent être réalisés séparément.
- Le suivi d'avancement est dans `Flightphp-Avancement-20261208.md`.

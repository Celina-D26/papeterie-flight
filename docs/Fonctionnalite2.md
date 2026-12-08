# Fonctionnalité 2 — Niveau 2

**Titulaire principal : Tiavina**  
**Revue catalogue/commandes : Celina**

Ce fichier est le backlog de réalisation du niveau 2. Les cases cochées correspondent à des fonctions déjà présentes dans le dépôt ; les cases vides sont les tâches restantes. Les agents peuvent prendre les tâches une par une, sans modifier le périmètre des tâches voisines.

## Règles de réalisation par les agents

- Prendre une tâche non cochée et annoncer son identifiant avant de commencer.
- Travailler sur une branche `feature/...` créée depuis `develop`, jamais directement sur `main`.
- Garder les noms des tables et des colonnes en français, conformément à `docs/modele.md`.
- Compléter le code, les contrôles d'accès et les tests utiles à la tâche ; mettre à jour ce backlog et `Flightphp-Avancement-20261208.md`.
- Vérifier le diff et les tests pertinents, puis créer un commit descriptif, pousser la branche et ouvrir une Pull Request vers `develop`.
- Faire relire avant le merge. Après le merge, cocher la tâche et noter le commit/PR ci-dessous.
- Ne jamais mettre de secret réel (dont le code d'entreprise) dans Git.

## Décision préalable — parcours de commande

- [x] **F2-00 — Valider le public cible du catalogue et de la commande** : le modèle actuel est une gestion interne ; `utilisateur` est l'employé et `clients` contient les clients commerciaux. Décider si le catalogue public est une vitrine avec commande saisie par un employé connecté, ou si un client final peut commander directement. Si le client final commande, définir comment l'identifier et rattacher sa commande à `clients` avant de coder le parcours.

**Décision retenue :** le catalogue sert de vitrine consultable publiquement. Les commandes restent une action interne : un employé connecté choisit un client enregistré et saisit la commande ; le bouton « Commander » du produit mène à ce formulaire. Le rôle `utilisateur` reste un employé, et non un compte client final.
**Validée par :** Tiavina (demande de page catalogue et parcours fiche/commande ; décision conforme au modèle de données actuel).
**Date :** 08/12/2026

## F2-01 — Produits et catégories

**Titulaire : Celina** · **Revue : Tiavina**

- [x] Tables `produits` et `categories` présentes dans `database/schema.sql`.
- [x] Liste des produits avec catégorie, recherche, filtres, tri et pagination.
- [x] Création et modification d'un produit avec validation serveur.
- [x] Création, renommage et suppression contrôlée des catégories.
- [x] Écriture du catalogue réservée au gestionnaire ; lecture du catalogue et des fiches accessible publiquement.
- [x] Ajouter une fiche produit dédiée avec route `/produits/{id}` et réponse 404 pour un identifiant inexistant.
- [x] Ajouter depuis la liste un lien explicite vers la fiche produit (le nom du produit est un lien).
- [x] Ajouter depuis la fiche un lien/action vers le parcours de commande, après validation de F2-00 (bouton « Commander ce produit » vers `/commandes/nouvelle?produit={id}` : parcours employé connecté ; à revoir si F2-00 décide qu'un client final commande directement).
- [x] Rendre le catalogue et les fiches produit accessibles aux visiteurs ; rediriger les visiteurs vers la connexion au clic sur « Commander », puis revenir au formulaire de commande après connexion ou inscription.
- [ ] Vérifier la fiche, les droits et les états vide/erreur dans le navigateur.

**Critères d'acceptation :** un rôle autorisé peut ouvrir une fiche existante ; un identifiant inexistant donne une vraie 404 ; chaque lien mène au bon produit et les rôles non autorisés sont refusés côté serveur.

## F2-02 — Commandes et lignes de commande

**Titulaire : Celina** · **Revue : Tiavina**

- [x] Tables `commandes` et `lignes_commande` avec clés étrangères et contraintes.
- [x] Création d'une commande comprenant plusieurs produits.
- [x] Validation du client, des produits et du stock côté serveur.
- [x] Stock décrémenté à la création dans une transaction ; prix courant copié dans `prix_unitaire`.
- [x] Total calculé depuis les lignes et détail montrant client, produits, quantités et montants.
- [x] Un utilisateur ne voit que ses commandes ; le gestionnaire voit toutes les commandes.
- [x] Paiement et annulation réservés au gestionnaire ; annulation avec remise en stock.
- [x] Rendre atomique la transition de statut pour qu'une commande ne puisse être annulée/payée qu'une fois, même en cas de requêtes concurrentes.
- [x] Ajouter un test de transition répétée/concurrente et vérifier que le stock ne change qu'une fois.
- [x] Faire la recette navigateur création → détail → paiement/annulation.

**Critères d'acceptation :** échec de validation sans commande partielle ; stock cohérent ; prix historique stable ; accès aux commandes d'autrui refusé ; transition de statut appliquée une seule fois.

## F2-03 — Tri, recherche et filtres

**Titulaire : Celina** · **Revue : Tiavina**

- [x] Tri, recherche, filtres et pagination côté serveur sur clients, produits et commandes.
- [x] Paramètres de liste transmis par l'URL et conservés par la pagination.
- [x] État vide avec indication lorsque la liste filtrée ne contient aucun résultat.
- [x] Ajouter un délai avant l'envoi automatique de la recherche textuelle ; garder la soumission accessible sans JavaScript.
- [x] Vérifier que le tri s'applique à l'ensemble filtré avant pagination.
- [ ] Vérifier filtres combinés, URL partageable et retour depuis une fiche.
- [ ] Documenter un essai sur un volume de données choisi et mesuré par le binôme.

**Critères d'acceptation :** combiner recherche et filtres donne les mêmes résultats après rafraîchissement ; tri et pagination ne perdent pas les paramètres ; la recherche n'envoie pas une requête à chaque frappe.

## F2-04 — Formulaires et retours de validation

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Validation côté serveur pour les principaux formulaires.
- [x] Messages de validation proches des champs et conservation des valeurs pour clients, produits et commandes.
- [x] Bouton d'attente/désactivation côté interface pendant la soumission.
- [x] Jeton CSRF sur les actions de modification.
- [x] Inscription sans confirmation de mot de passe selon le choix ergonomique du binôme ; bouton œil pour afficher/masquer le mot de passe.
- [x] Associer les erreurs des champs client et produit avec `aria-describedby`/`aria-invalid` ; placer le focus sur l'erreur globale après réponse serveur.
- [x] Ajouter une protection côté navigateur et un jeton serveur à usage unique pour la création de commande.
- [x] Rejeter les identifiants client/produit et quantités de commande qui ne sont pas des entiers positifs valides.
- [x] Tester le contrôleur : quantité mal formée refusée et POST rejoué refusé sans nouvelle création.
- [ ] Vérifier au clavier l'ordre de tabulation, le focus après erreur et l'accès au bouton œil.
- [ ] Vérifier l'annonce des erreurs par technologie d'assistance.
- [ ] Compléter la checklist de recette des formulaires après essai navigateur.

### Checklist manuelle restante pour F2-04

- [ ] Inscription : tabuler du nom à l'e-mail, au mot de passe, au bouton œil puis à la soumission ; vérifier que le focus reste prévisible.
- [ ] Bouton œil : l'activer avec Entrée puis Espace ; vérifier l'affichage du mot de passe, le nom accessible « Afficher/Masquer le mot de passe » et l'état `aria-pressed`.
- [ ] Client/produit : envoyer un formulaire invalide ; vérifier que le focus arrive au message, que Tab atteint le champ et que le lecteur d'écran annonce l'erreur liée.
- [ ] Commande : essayer une quantité invalide puis un stock insuffisant ; vérifier l'erreur, la conservation de la saisie et le refus du second envoi.
- [ ] Refaire ces parcours à largeur mobile et sans JavaScript pour confirmer que les actions essentielles restent utilisables.

**Critères d'acceptation :** aucune donnée invalide n'est persistée ; la saisie est conservée après erreur ; erreurs et succès sont compréhensibles ; fonctionnement clavier utilisable.

## F2-05 — Suppressions et conservation de l'historique

**Titulaire : Celina** · **Revue : Tiavina**

- [x] Suppression logique des clients et produits avec `supprime_le`.
- [x] Les listes masquent les enregistrements supprimés.
- [x] Confirmation avant suppression de client et interdiction de suppression définitive par clé étrangère (`ON DELETE RESTRICT`).
- [x] Les commandes conservent les références et prix historiques.
- [x] Confirmer si le niveau 2 nécessite une corbeille/restauration ou si la suppression logique suffit. **Décision : la suppression logique suffit** (aucune corbeille ni restauration au niveau 2).
- [x] Si restauration retenue, définir les règles sur les commandes liées, les droits et les tests de restauration. **Sans objet** : pas de restauration retenue.
- [x] Décider si une suppression définitive admin et un journal d'audit appartiennent au niveau 3 ; ne pas les ajouter sans décision de périmètre. **Décision : niveau 3**, rien n'est ajouté maintenant.

**Comportement expliqué à l'utilisateur :** seul le gestionnaire peut supprimer un client ou retirer un produit. La ligne disparaît des listes et des formulaires de commande, mais les commandes gardent leurs références et le prix unitaire enregistré. Le nom du produit est lu depuis la fiche liée : si le produit est renommé, l'ancien nom n'est pas figé dans la commande. Ce n'est pas réversible depuis l'application (pas de corbeille). Les boîtes de confirmation le disent avant de valider.

**Critères d'acceptation :** aucune suppression ne casse une commande historique ; le comportement et les rôles sont expliqués à l'utilisateur.

## F2-06 — Tableau de bord

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Indicateurs clients actifs, produits actifs, stock bas, commandes en cours et commandes à préparer aujourd'hui.
- [x] Graphique du nombre de commandes sur une période sélectionnable.
- [x] Utilisateur limité à ses propres commandes ; gestionnaire voit les indicateurs globaux.
- [x] Définir l'indicateur financier : total des lignes des commandes payées, créées dans la période sélectionnée.
- [x] Implémenter l'indicateur avec la période du tableau de bord et la restriction utilisateur/gestionnaire.
- [x] Vérifier par test que le total global correspond à la somme des totaux par employé et qu'une période vide vaut zéro.
- [ ] Recetter le tableau de bord et son état sans commande dans le navigateur.

**Règle financière retenue :** chiffre d'affaires payé = somme des lignes des commandes créées pendant la période sélectionnée et actuellement au statut `payee`. Le schéma ne garde pas la date de paiement, donc la période se base sur la date de création de commande. Le tableau de bord d'un employé ne somme que ses commandes ; celui du gestionnaire somme toutes les commandes.

**Critères d'acceptation :** chaque indicateur a une définition et une période visibles ; les chiffres correspondent aux commandes filtrées et aux droits du rôle.

## F2-07 — Profil et paramètres

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Modifier nom et e-mail.
- [x] Changer le mot de passe après vérification de l'ancien.
- [x] Rôle affiché sans champ de modification dans le profil.
- [ ] Recetter erreurs, messages, conservation de saisie et changement de mot de passe dans le navigateur.
- [x] Décider la confirmation d'e-mail : pas de confirmation à ce stade, car aucun service e-mail n'est configuré ; conserver une adresse valide et unique, et réévaluer avec la récupération e-mail du niveau 3.

**Critères d'acceptation :** une requête de profil ne peut pas modifier le rôle ; mauvais ancien mot de passe refusé ; nouveau mot de passe haché.

## F2-08 — Navigation et retours utilisateur

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Menu adapté aux rôles, fil d'Ariane, page 404 et pages détail/formulaire.
- [x] Messages succès/erreur, états vides et confirmations pour les suppressions concernées.
- [ ] Tester actualisation, retour navigateur et conservation des filtres sur les principales listes.
- [ ] Vérifier les liens morts et les réponses 403/404 dans le navigateur.
- [ ] Vérifier le comportement sans JavaScript pour les actions essentielles.

## F2-09 — Design et accessibilité

**Titulaire : Binôme** · **Revue : Binôme**

- [x] Palette, typographie, composants réutilisés et dix maquettes desktop présents.
- [x] CSS responsive et états de focus déclarés.
- [ ] Comparer chaque écran réel à sa maquette dans le navigateur.
- [ ] Mesurer et noter les contrastes des textes et composants.
- [ ] Tester largeur mobile, zoom, navigation clavier et zones tactiles.
- [ ] Faire essayer le parcours principal par une personne extérieure et consigner les retours.

## F2-10 — Recette et livraison du niveau 2

**Titulaire : Binôme**

- [x] Tests automatisés SQLite disponibles (`php tests/run.php`).
- [ ] Vérifier la syntaxe et lancer toute la suite après chaque lot.
- [ ] Faire une recette par rôle : visiteur, utilisateur, gestionnaire, administrateur.
- [ ] Faire la démonstration attendue : inscription avec code d'entreprise, client, commande multi-lignes, filtres, action interdite, suppression confirmée et tableau de bord.
- [ ] Compléter `Flightphp-Avancement-20261208.md` avec les résultats réellement observés.
- [ ] Faire relire les changements par l'autre membre avant merge.

## Journal des lots fusionnés

| Tâche(s) | Branche / PR | Commit fusionné | Date | Vérifié par |
|---|---|---|---|---|
| — | — | — | — | — |

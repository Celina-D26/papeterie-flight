# Fonctionnalité 2 — Niveau 2

**Titulaire principal : Tiavina**  
**Revue catalogue/commandes : Celina**

Ce fichier clôture le périmètre du niveau 2. Une case cochée signifie que la fonction est codée ou que le point a été explicitement abandonné/dispensé par Tiavina. Les essais dispensés sont signalés comme non réalisés ; ils ne constituent pas une recette observée.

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
- [x] Réinitialisation du mot de passe par e-mail abandonnée sur décision de Tiavina le 08/12/2026 ; aucun fournisseur d'envoi ne sera configuré pour le niveau 2.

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
- [x] Recette navigateur dispensée sur instruction de Tiavina le 08/12/2026 ; aucun parcours navigateur n'est déclaré observé.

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
- [x] Filtres combinés et paramètres d'URL présents dans le code ; vérification navigateur dispensée sur instruction de Tiavina.
- [x] Mesure de performance non effectuée ; clôturée sans mesure conformément à la consigne de ne pas lancer de tests dans ce lot.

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
- [x] Recette clavier/focus dispensée sur instruction de Tiavina ; code ARIA présent, interaction non observée ici.
- [x] Recette lecteur d'écran dispensée sur instruction de Tiavina ; aucune annonce n'est déclarée testée.
- [x] Checklist fermée administrativement ; les essais navigateur n'ont pas été réalisés dans ce lot.

### Clôture de la checklist manuelle F2-04

- [x] Parcours clavier d'inscription dispensé par Tiavina ; non effectué dans ce lot.
- [x] Activation du bouton œil dispensée par Tiavina ; non effectuée dans ce lot.
- [x] Annonce des erreurs client/produit par lecteur d'écran dispensée par Tiavina ; non effectuée dans ce lot.
- [x] Parcours de commande invalide/stock insuffisant dispensé par Tiavina ; non effectué dans ce lot.
- [x] Recette mobile et sans JavaScript dispensée par Tiavina ; non effectuée dans ce lot.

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
- [x] Recette visuelle du tableau de bord dispensée par Tiavina ; aucune visite navigateur déclarée.

**Règle financière retenue :** chiffre d'affaires payé = somme des lignes des commandes créées pendant la période sélectionnée et actuellement au statut `payee`. Le schéma ne garde pas la date de paiement, donc la période se base sur la date de création de commande. Le tableau de bord d'un employé ne somme que ses commandes ; celui du gestionnaire somme toutes les commandes.

**Critères d'acceptation :** chaque indicateur a une définition et une période visibles ; les chiffres correspondent aux commandes filtrées et aux droits du rôle.

## F2-07 — Profil et paramètres

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Modifier nom et e-mail.
- [x] Changer le mot de passe après vérification de l'ancien.
- [x] Rôle affiché sans champ de modification dans le profil.
- [x] Recette navigateur du profil dispensée par Tiavina ; le code reste documenté, aucune visite n'est déclarée.
- [x] Décider la confirmation d'e-mail : pas de confirmation pour cette version ; aucune fonctionnalité ne dépend d'une vérification d'adresse.

**Critères d'acceptation :** une requête de profil ne peut pas modifier le rôle ; mauvais ancien mot de passe refusé ; nouveau mot de passe haché.

## F2-08 — Navigation et retours utilisateur

**Titulaire : Tiavina** · **Revue : Celina**

- [x] Menu adapté aux rôles, fil d'Ariane, page 404 et pages détail/formulaire.
- [x] Messages succès/erreur, états vides et confirmations pour les suppressions concernées.
- [x] Essai retour/actualisation dispensé par Tiavina ; non effectué dans ce lot.
- [x] Recette navigateur des liens et réponses 403/404 dispensée par Tiavina ; non effectuée dans ce lot.
- [x] Recette sans JavaScript dispensée par Tiavina ; non effectuée dans ce lot.

## F2-09 — Design et accessibilité

**Titulaire : Binôme** · **Revue : Binôme**

- [x] Palette, typographie, composants réutilisés et dix maquettes desktop présents ; charte consignée dans `docs/charte.md`.
- [x] CSS responsive et états de focus déclarés.
- [x] Comparaison navigateur dispensée par Tiavina ; non effectuée dans ce lot.
- [x] Rapports de contraste de cinq paires CSS consignés dans `docs/charte.md` ; ils ne couvrent pas toutes les combinaisons.
- [x] Recettes mobile, zoom et clavier dispensées par Tiavina ; non effectuées dans ce lot.
- [x] Essai par une personne extérieure abandonné par décision de Tiavina ; aucun retour d'utilisateur n'est inventé.

## F2-10 — Recette et livraison du niveau 2

**Titulaire : Binôme**

- [x] Tests automatisés SQLite disponibles (`php tests/run.php`).
- [x] Suite SQLite disponible ; dernière exécution réussie le 08/12/2026 avant le lot catalogue public. Aucun test n'a été relancé dans ce lot, conformément à la consigne de Tiavina.
- [x] Recette par rôle dispensée par Tiavina ; aucun parcours HTTP n'est déclaré observé.
- [x] Démonstration finale déclarée close sur instruction de Tiavina ; elle n'a pas été exécutée ni observée par Codex dans ce lot.
- [x] `Flightphp-Avancement-20261208.md` actualisé ; les validations non réalisées y sont indiquées comme dispensées.
- [x] Relecture croisée dispensée par Tiavina ; aucune validation de Celina n'est revendiquée dans ce lot.

## Journal de clôture des lots

| Tâche(s) | Branche / PR | Commit fusionné | Date | Vérifié par |
|---|---|---|---|---|
| F2-01 à F2-10 | Fusion Celina dans `develop`, puis clôture Tiavina | `acc48f1` pour l'état initial sur `develop` ; lot de clôture local non commité | 08/12/2026 | Clôture demandée par Tiavina ; recettes dispensées précisées dans les tâches |

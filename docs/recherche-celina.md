# Recherche — listes, fiches, formulaires et suppression

## Liste

Éléments attendus : recherche, filtres, tri, pagination, état vide, indication du nombre de résultats et actions accessibles. Les critères sont conservés dans l’URL pour partager ou recharger la vue. La requête doit compter séparément les résultats et appliquer `LIMIT`/`OFFSET`; les colonnes de tri sont choisies dans une liste blanche, tandis que les valeurs de recherche utilisent des paramètres PDO.

Pièges : charger toutes les lignes, ne trier que la page affichée, perdre les filtres au changement de page, et afficher une liste vide sans explication. Le délai de recherche peut être ajouté côté navigateur si la recherche automatique est adoptée; ici, le formulaire explicite évite les requêtes à chaque frappe.

## Détail

Une fiche montre les champs utiles, les informations absentes avec un libellé explicite, les actions permises et un lien de retour. L’identifiant est validé et une ressource absente renvoie une 404. Ne pas exposer les champs d’authentification ni des informations sans utilité métier.

## Formulaire

Les champs ont des labels, des types adaptés et des contraintes côté navigateur. Le serveur revalide toujours les données, conserve les saisies en cas d’erreur et échappe les valeurs réaffichées. Les requêtes SQL utilisent des paramètres; les formulaires de mutation portent un jeton CSRF.

## Suppression et retours

La suppression client et produit est logique (`supprime_le`) pour conserver les références historiques. Le gestionnaire seul supprime un client ou modifie le catalogue; une confirmation prévient les clics accidentels. Une commande est annulée par changement de statut et les articles retournent au stock dans une transaction. Les succès et erreurs sont textuels et utilisent `role=status` ou `role=alert`, sans dépendre de la couleur seule.

## Accessibilité et design system

Palette issue des maquettes : fond ivoire, encre sombre vert nuit, accent vert profond, terre cuite pour le danger, ambre pour le focus. La feuille `public/style.css` centralise la typographie, les espacements, les contrôles, les tableaux, les états de focus visibles et l’adaptation aux petites fenêtres. Les formulaires associent chaque contrôle à un label; les tableaux ont des en-têtes; la navigation de pagination est nommée.

## Scénarios de vérification manuelle

1. Ouvrir `/clients` avec des données puis sans client actif : vérifier tableau puis état vide.
2. Ajouter un client valide; vérifier qu’il apparaît et que la fiche s’ouvre.
3. Soumettre un nom vide ou une adresse e-mail invalide; vérifier les messages et la conservation des saisies.
4. Modifier un client puis vérifier les nouvelles valeurs.
5. Annuler une confirmation de suppression puis confirmer une autre suppression; vérifier que la seconde disparaît de la liste.
6. Ouvrir un identifiant absent : vérifier la réponse 404.
7. Créer plus de dix clients, filtrer et trier, puis naviguer entre les pages sans perdre les critères.
8. Au clavier, parcourir formulaires, liens et boutons; vérifier que le focus est visible et que les alertes sont compréhensibles.
9. Filtrer les produits par texte, catégorie et stock, vérifier l’ordre prix/stock/nom et essayer les actions du gestionnaire.
10. Créer une commande avec plusieurs lignes, vérifier le total et la décrémentation du stock, l’annuler en gestionnaire et vérifier le restockage.
11. Essayer d’ouvrir les routes de suppression produit et de modification produit avec un compte utilisateur; vérifier la réponse 403.
12. Modifier le rôle d’un compte dans l’administration puis recharger sa session : les droits suivants doivent correspondre au rôle enregistré en base.

Les tests automatisés des modèles et du middleware s’exécutent avec `php tests/run.php`. La recette visuelle et navigateur reste à exécuter en binôme.

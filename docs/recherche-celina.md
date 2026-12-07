# Recherche — listes, fiches, formulaires et suppression

## Liste

Éléments attendus : recherche, filtres, tri, pagination, état vide, indication du nombre de résultats et actions accessibles. Les critères sont conservés dans l’URL pour partager ou recharger la vue. La requête doit compter séparément les résultats et appliquer `LIMIT`/`OFFSET`; les colonnes de tri sont choisies dans une liste blanche, tandis que les valeurs de recherche utilisent des paramètres PDO.

Pièges : charger toutes les lignes, ne trier que la page affichée, perdre les filtres au changement de page, et afficher une liste vide sans explication. Le délai de recherche peut être ajouté côté navigateur si la recherche automatique est adoptée; ici, le formulaire explicite évite les requêtes à chaque frappe.

## Détail

Une fiche montre les champs utiles, les informations absentes avec un libellé explicite, les actions permises et un lien de retour. L’identifiant est validé et une ressource absente renvoie une 404. Ne pas exposer les champs d’authentification ni des informations sans utilité métier.

## Formulaire

Les champs ont des labels, des types adaptés et des contraintes côté navigateur. Le serveur revalide toujours les données, conserve les saisies en cas d’erreur et échappe les valeurs réaffichées. Les requêtes SQL utilisent des paramètres; les formulaires de mutation portent un jeton CSRF.

## Suppression et retours

La suppression client est logique (`supprime_le`) pour conserver les références historiques des commandes. Une confirmation prévient les clics accidentels. Les succès et erreurs sont textuels et utilisent `role=status` ou `role=alert`, sans dépendre de la couleur seule.

## Accessibilité et design system

Palette : bleu profond pour les titres, bleu pour les liens/actions, gris clair pour les surfaces, ambre pour le focus et rouge/vert accompagnés d’un texte pour les alertes. La feuille `public/style.css` centralise la typographie, les espacements, les contrôles, les tableaux, les états de focus visibles et l’adaptation mobile. Les formulaires associent chaque contrôle à un label; les tableaux ont des en-têtes; la navigation de pagination est nommée.

## Scénarios de vérification manuelle

1. Ouvrir `/clients` avec des données puis sans client actif : vérifier tableau puis état vide.
2. Ajouter un client valide; vérifier qu’il apparaît et que la fiche s’ouvre.
3. Soumettre un nom vide ou une adresse e-mail invalide; vérifier les messages et la conservation des saisies.
4. Modifier un client puis vérifier les nouvelles valeurs.
5. Annuler une confirmation de suppression puis confirmer une autre suppression; vérifier que la seconde disparaît de la liste.
6. Ouvrir un identifiant absent : vérifier la réponse 404.
7. Créer plus de dix clients, filtrer et trier, puis naviguer entre les pages sans perdre les critères.
8. Au clavier, parcourir formulaires, liens et boutons; vérifier que le focus est visible et que les alertes sont compréhensibles.
9. Filtrer les produits par texte et catégorie, puis vérifier l’ordre prix/stock/nom.
10. Ouvrir les commandes sans donnée puis avec données de démonstration; comparer total et statut aux lignes enregistrées.

Ces scénarios décrivent la recette attendue; ils ne remplacent pas encore des tests automatisés.

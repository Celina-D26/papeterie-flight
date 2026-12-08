# Tâches de Celina

## Code

- [x] Clients : liste SQLite, filtre d’activité, tri, recherche, pagination, détail, création, édition et suppression logique.
- [x] Validation serveur, état vide, messages de succès/erreur, CSRF et confirmation avant suppression.
- [x] Produits et catégories : consultation, ajout, modification, suppression logique, filtres de catégorie/stock, recherche, tri, pagination et alerte de stock bas.
- [x] Commandes : liste filtrée/paginée, détail, saisie avec plusieurs articles, vérification du stock et total calculé.
- [x] Annulation de commande avec remise en stock transactionnelle et statut payé réservé au gestionnaire.
- [x] Contrôles de rôle sur les routes selon le tableau commun; suppression de client et gestion catalogue réservées au gestionnaire.

## Recherche et interface

- [x] Recherche sur les listes, fiches, formulaires, suppression et retours utilisateur documentés dans `docs/recherche-celina.md`.
- [x] Pages rapprochées des dix références PNG desktop dans `docs/maquettes/`.
- [x] Design system ivoire/vert, accessibilité clavier, états d’erreur/vide/succès et adaptation de largeur dans `public/style.css`.
- [x] Scénarios automatisés SQLite et middleware dans `tests/run.php`.
- [x] Recette visuelle dispensée par Tiavina le 08/12/2026 ; aucun essai navigateur n'est déclaré.

## En commun

- [x] Modèle SQLite suivi dans `docs/modele.md`.
- [x] Maquettes desktop documentées dans `docs/maquettes.md`.
- [x] Démonstration et revue croisée closes administrativement sur instruction de Tiavina ; le journal et le bilan sont renseignés sans inventer de durée ni de retour externe.

## Limites connues

- La réinitialisation du mot de passe affiche une information : aucun service d’envoi d’e-mail n’est configuré.
- Les comptes de démonstration documentés dans le README sont réservés au développement local.
- Les PNG sont les références visuelles; la comparaison côte à côte a été dispensée par Tiavina et n'est pas déclarée réalisée.

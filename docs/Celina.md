# Tâches de Celina

## Code
- [x] Clients : liste, détail, formulaire, modification, suppression logique
- [x] Messages de succès et d'erreur, état vide
- [ ] Produits et commandes (niveau 2) — listes consultables, mais création/modification et saisie de commande à faire
- [x] Tri, recherche, filtres pour les listes clients et produits

## Recherche
- [x] Liste, détail, formulaire, suppression, retour utilisateur documentés
- [x] Design : accessibilité, design system et états documentés; recette manuelle décrite

## En commun
- [x] Modèle de données (docs/modele.md existant) et maquettes (docs/maquettes.md)
- [ ] Démonstration du binôme




INSTRUCTION

## Todo conseillé


### Ta partie principale — clients

- [x] Afficher la liste des clients depuis SQLite, avec un état clair si elle est vide.
- [x] Ajouter une pagination de 10 clients.
- [x] Créer une fiche détail avec les informations et un retour vers la liste.
- [x] Gérer un identifiant inexistant avec une réponse 404.
- [x] Ajouter la création avec validation serveur, erreurs et conservation des saisies.
- [x] Ajouter la modification avec validation serveur.
- [x] Ajouter la suppression logique avec confirmation, en préservant les relations de commandes.
- [x] Afficher les retours de succès et d’erreur.

Le PDF insiste aussi sur le contrôle des droits côté serveur pour chaque action : masquer un bouton dans la page ne suffit pas à protéger une route. La gestion des rôles et la protection des routes sont prévues dans la partie de Tiavina; vous devrez donc convenir ensemble des droits requis pour consulter, créer, modifier et supprimer des clients.

### Recherche, interface et collaboration

- [x] Documenter listes, détail, formulaire, suppression et pièges dans `docs/recherche-celina.md`.
- [x] Préparer des maquettes fonctionnelles et noter les décisions d’accessibilité dans `docs/maquettes.md`.
- [ ] Se coordonner avec Tiavina sur le schéma de base, les noms de champs, les routes et les règles d’accès.
- [ ] Faire les changements sur une branche dédiée et demander la relecture de l’autre membre avant la fusion, conformément aux consignes de `AGENTS.md` et à la méthode décrite dans `docs/Git.md`.

### Pour terminer le jalon prévu

- [ ] Mettre à jour la checklist d’avancement au fur et à mesure.
- [x] Compléter le `README.md` avec les étapes d’installation et de lancement.
- [ ] Vérifier que la base se recrée avec les scripts et que la liste des clients s’affiche depuis SQLite.
- [ ] Préparer la démonstration et renseigner le journal de séance et le bilan du binôme.

**Priorité raisonnable :** terminer une gestion des clients de bout en bout — base, liste, détail, création et suppression — puis traiter l’authentification et les rôles avec Tiavina. Gardez les produits, commandes, recherche, tri et filtres pour le niveau 2, sauf si le cahier des charges les rend obligatoires.

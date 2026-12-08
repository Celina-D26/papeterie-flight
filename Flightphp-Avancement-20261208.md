# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | tiavinax |
| ETU 1 (numéro étudiant du membre 1) | 3955 |
| Membre 2 (user git) | Celina-26 |
| ETU 2 (numéro étudiant du membre 2) | 4372 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | papeterie-flight |
| Adresse du dépôt Git | https://github.com/tiavinax/papeterie-flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [ok] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ok] Les rôles et la protection des routes fonctionnent
- [ok] Les clients : liste, détail, création, modification et suppression avec confirmation
- [ok] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ok] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** à réévaluer lors du scan global après fusion dans `develop` ; cette mise à jour porte sur le suivi du niveau 2.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé* | 08/12/2026 |
| 2 | Commandes et lignes de commande | Terminé* | Date exacte non consignée |
| 3 | Tri, recherche et filtres | Terminé* | Date exacte non consignée |
| 4 | Formulaires complets | En cours | — |
| 5 | Suppression logique et conservation de l'historique | Terminé* | Date exacte non consignée |
| 6 | Tableau de bord | Terminé* | 08/12/2026 pour le chiffre d'affaires |
| 7 | Profil et paramètres | Terminé* | Date exacte non consignée |
| 8 | Navigation et retours à l'utilisateur | En cours | — |
| 9 | Design finalisé | En cours | — |
| 10 | Jalon final et démonstration | En cours | — |

> `Terminé*` signifie que les fonctions principales sont présentes dans le code ; la recette visuelle et fonctionnelle dans le navigateur reste à faire. Les étapes 1, 3, 4, 5, 6, 8 et 9 comportent encore des vérifications manuelles ou des éléments hors périmètre, détaillés ci-dessous. Les dates exactes non consignées ne sont pas inventées.

**État mis à jour le 08/12/2026 :** `/` et `/produits` affichent le catalogue public ; les fiches produit sont publiques et le parcours « Commander » revient au formulaire après connexion ou inscription. Le tableau de bord est sur `/tableau-de-bord`. Commandes multi-lignes, historique des prix et transitions de statut sont couverts par les tests SQLite précédemment exécutés. Les listes ont recherche, filtres, tri, pagination et délai de recherche. Les suppressions logiques sont en place ; suppression définitive et corbeille sont hors niveau 2 selon la décision du binôme (voir F2-05). Le tableau de bord inclut le chiffre d'affaires des commandes payées de la période, avec restriction par utilisateur. Les recettes navigateur, clavier/lecteur d'écran, mobile/contraste et démonstration par rôle restent à réaliser.

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `categories` et `produits` ajoutées au schéma | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Liste des produits avec leur catégorie | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Détail d'un produit | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Droits : lecture publique, écriture réservée au gestionnaire | [x] | Mis en place sur `develop` le 08/12/2026 | ETU 1 et ETU 2 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

les tables et colonnes sont nommées en français conformément à `docs/modele.md`. Les clés étrangères protègent les références entre catégories, produits, commandes, lignes et utilisateurs. Le schéma refuse un prix ou un stock négatif, une quantité nulle ou négative, et la suppression physique d'une donnée encore référencée (`ON DELETE RESTRICT`).

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `commandes` et `lignes_commande` avec clés étrangères et contraintes | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Création d'une commande avec plusieurs lignes | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Prix unitaire copié dans la ligne (`prix_unitaire`) | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Total de la commande calculé depuis ses lignes | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Statuts (`en_cours`, `payee`, `annulee`) et changements de statut | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Un utilisateur n'accède qu'à ses propres commandes | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Paiement et annulation réservés au gestionnaire | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |

**Explication :** chaque ligne conserve la quantité et le prix unitaire au moment de la commande. Le total est la somme de `quantite × prix_unitaire` pour toutes ses lignes. Copier le prix protège l'historique si le prix du catalogue change ensuite.

**Contrôle des droits dans le code :** les routes et requêtes de commande appliquent une restriction par identifiant d'utilisateur ; le gestionnaire accède au périmètre global. Recette navigateur par rôle à réaliser avant la démonstration.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri côté serveur avant la pagination | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Recherche textuelle avec délai de déclenchement | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Filtres disponibles selon la liste (statut, date, catégorie, stock, etc.) | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse et la pagination | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Message clair quand aucun résultat ne correspond | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |

**Chemin d'un filtre :** le formulaire envoie les critères dans l'URL en paramètres GET. Le contrôleur lit et valide ces critères, puis les transmet au modèle. Le modèle construit la requête SQL paramétrée, applique recherche et filtres, puis tri et pagination.

**Essai de performance sur un grand volume :** non réalisé ; le volume et la durée restent à mesurer.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné et relié au contrôle pour clients/produits
- [x] Saisie conservée après une erreur (clients, produits, commandes)
- [x] Protection contre le double envoi côté interface et jeton serveur à usage unique pour une nouvelle commande
- [x] Validation côté serveur au moins aussi stricte que côté client pour les données contrôlées
- [ ] Recette clavier/lecteur d'écran et vérification du focus après erreur (associations ARIA et focus après erreur ajoutés ; vérification manuelle encore nécessaire)
- [x] Règles de validation des principaux formulaires consignées ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription / code d'entreprise | Code configuré côté serveur ; nom obligatoire (200 caractères max.), e-mail valide, mot de passe d'au moins 8 caractères avec lettre et chiffre ; rôle forcé à `utilisateur`. | Code incorrect/non configuré ; nom, e-mail ou mot de passe invalide ; e-mail déjà utilisé. |
| Connexion | E-mail recherché en base, hachage vérifié ; limite actuelle de 5 échecs par session sur 15 minutes. | Message générique pour e-mail inconnu ou mot de passe incorrect ; délai après trop d'essais. |
| Client | Nom obligatoire (120 caractères max.) ; e-mail facultatif valide ; téléphone 40 caractères max. ; adresse 500 caractères max. | Erreur sous le champ concerné ; saisie conservée. |
| Produit | Nom obligatoire (200 caractères max.) ; catégorie existante ; prix entier ≥ 0 ; stock entier ≥ 0. | Erreur sous le champ concerné ; saisie conservée. |
| Commande | Client actif ; tableaux d'articles valides ; IDs et quantités entiers positifs ; produits actifs et stock suffisant ; jeton de formulaire à usage unique. | Erreur générale sur client/article/stock ; rejeu refusé avec statut 409. |
| Profil | Nom non vide (200 caractères max.) ; e-mail valide et unique ; changement de mot de passe avec ancien mot de passe et règle lettre/chiffre. | Message d'erreur du formulaire ; données du profil conservées. |

---

## Étape 5 : Suppression logique et conservation de l'historique

- [x] Champ `supprime_le` présent sur les clients et produits
- [x] La suppression normale renseigne `supprime_le` au lieu d'effacer la ligne
- [x] Les listes, recherches et sélecteurs de commande ignorent les lignes supprimées
- [x] Les clés étrangères empêchent de supprimer physiquement un enregistrement encore référencé
- [x] Les clés étrangères conservent les références des commandes et les lignes conservent le prix unitaire historique
- [x] Suppression définitive et journal d'audit identifiés comme hors périmètre du niveau 2 (niveau 3)

**Règle choisie pour les données liées :** les références historiques sont conservées ; le retrait d'un client ou produit est logique. Aucune corbeille ni restauration n'est prévue au niveau 2.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | Présent dans le code (date non consignée) | ETU 1 |
| Chiffre d'affaires payé sur période | [x] | 08/12/2026 | ETU 1 |
| Commandes en attente | [x] | Présent dans le code (date non consignée) | ETU 1 |
| Choix de la période | [x] | Présent dans le code (date non consignée) | ETU 1 |
| Graphique d'évolution adapté à la donnée | [x] | Présent dans le code (date non consignée) | ETU 1 |
| Cohérence des totaux des commandes payées | [x] | 08/12/2026 (test SQLite) | ETU 1 |

**Type de graphique choisi et justification :** barres hebdomadaires du nombre de commandes ; elles permettent de comparer l'activité entre périodes. Le chiffre d'affaires payé somme les lignes des commandes `payee` créées dans la période sélectionnée. Le schéma ne mémorise pas la date effective du paiement.

**Requête SQL principale du tableau de bord :** voir `Commande::chiffreAffaires()` dans `app/models/Commande.php`; elle somme `quantite * prix_unitaire` des commandes payées à partir de la date de début, avec filtre par utilisateur pour le rôle `utilisateur`.

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté par le contrôleur de profil
- [x] Test automatisé avec un POST injectant `role=administrateur` (08/12/2026)

**Résultat du test :** le contrôleur ne transmet au modèle que l'identifiant, le nom et l'e-mail ; après un POST contenant explicitement `role=administrateur`, le compte reste au rôle `utilisateur`.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane présent sur les écrans concernés (inspection du code, 08/12/2026)
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [x] Messages de succès et d'erreur implémentés (inspection du code, 08/12/2026)
- [x] Retour visuel pendant la soumission des formulaires concernés (inspection du code, 08/12/2026)
- [x] États vides implémentés sur les listes concernées (inspection du code, 08/12/2026)
- [x] Les erreurs de validation présentées par les contrôleurs sont des messages destinés à l'utilisateur (inspection du code, 08/12/2026)
- [x] Messages accompagnés d'un texte, pas uniquement de la couleur (inspection du code, 08/12/2026)

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** aucun essai navigateur réalisé à cette étape ; recette à effectuer.

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : non mesurée)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :** aucun retour de personne extérieure n'est encore consigné ; essai à organiser.

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration et nouvelles routes)
- [x] `database/schema.sql` et `database/seed.sql` présents et cohérents avec `docs/modele.md`
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Vérifications locales du 08/12/2026 :** lors du dernier passage, `php -l` a réussi sur `app/` et `tests/`, `php tests/run.php` s'est terminé par « Tous les tests ont réussi » et `git diff --check` n'a signalé aucun problème. La recette visuelle par rôle et la démonstration complète restent à faire dans un navigateur.

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Dernier commit déjà présent sur `develop` :** `acc48f1` (`Modif : Profil et paramètres`). Les changements du présent lot restent à committer par Tiavina.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étapes 4 et 6 | Assistant IA Codex | Renforcer la validation de commande et ajouter le chiffre d'affaires payé au tableau de bord | Syntaxe PHP et suite SQLite exécutées le 08/12/2026 ; résultats réussis | Code relu et adapté au schéma français et aux rôles du projet |
| Suivi et catalogue public | Assistant IA Codex | Scanner `develop`, exposer le catalogue et les fiches, garder la commande interne avec retour après authentification, actualiser les documents | Comparaison statique des routes, contrôleurs, vues et documents le 08/12/2026 ; aucun test relancé pour ce lot | Routes publiques, destination de retour locale après authentification, en-tête public et documentation alignés ; recette navigateur à faire |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Aucun exemple n'est consigné pour l'instant ; à compléter par le binôme s'il en relève un pendant la revue.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

À compléter par les membres du binôme avec une notion qu'ils peuvent expliquer eux-mêmes après la revue du code.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | Non consignée | Catalogue public à l'accueil, fiches publiques et retour vers la commande après authentification ; suivi et documentation alignés | Recettes navigateur, accessibilité, responsive et démonstration par rôle | Recette visuelle à effectuer sur un navigateur |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | F2-04, F2-06, F2-07 et F2-08 ; validation de parcours et rédaction du suivi (à confirmer par le binôme) |
| Membre 2 (ETU 2) | F2-01, F2-02, F2-03 et F2-05 ; catalogue, commandes, filtres et historique (à confirmer par le binôme) |

---

## Bilan du binôme

**Points réussis :** fonctionnalités principales du niveau 2 présentes dans le code et suivies par tâche ; tests SQLite automatisés disponibles.

**Difficultés principales du projet :** recette visuelle et vérifications d'accessibilité à réaliser ; les durées et retours du binôme ne sont pas consignés.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** à rédiger par le binôme avec ses propres mots pour valider l'appropriation du code.

**Points à reprendre avec l'enseignant :** confirmer le périmètre attendu pour suppression définitive, corbeille et recette d'accessibilité du niveau 2.

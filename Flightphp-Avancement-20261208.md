# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown. Clôture documentaire préparée le 08/12/2026 selon les décisions de Tiavina.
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
| 4 | Formulaires complets | Terminé* | 08/12/2026 |
| 5 | Suppression logique et conservation de l'historique | Terminé* | Date exacte non consignée |
| 6 | Tableau de bord | Terminé* | 08/12/2026 pour le chiffre d'affaires |
| 7 | Profil et paramètres | Terminé* | Date exacte non consignée |
| 8 | Navigation et retours à l'utilisateur | Terminé* | 08/12/2026 |
| 9 | Design finalisé | Terminé* | 08/12/2026 |
| 10 | Jalon final et démonstration | Terminé* | 08/12/2026 |

> `Terminé*` signifie que le code et les documents sont clôturés. Selon la décision de Tiavina du 08/12/2026, les essais navigateur, accessibilité et démonstration non effectués sont dispensés et ne sont pas présentés comme observés. Les dates exactes de réalisation non consignées ne sont pas inventées.

**État mis à jour le 08/12/2026 :** `/` et `/produits` affichent le catalogue public ; les fiches produit sont publiques et le parcours « Commander » revient au formulaire après connexion ou inscription. Le tableau de bord est sur `/tableau-de-bord`. Commandes multi-lignes, historique des prix et transitions de statut sont couverts par les tests SQLite précédemment exécutés. Les listes ont recherche, filtres, tri, pagination et délai de recherche. Les suppressions logiques sont en place ; suppression définitive et corbeille sont hors niveau 2 selon la décision du binôme (voir F2-05). Le tableau de bord inclut le chiffre d'affaires payé de la période, limité aux commandes de l'utilisateur. La recette visuelle, clavier/lecteur d'écran et démonstration sont dispensés par Tiavina et n'ont pas été observés dans ce lot.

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

**Contrôle des droits dans le code :** les routes et requêtes appliquent une restriction par identifiant d'utilisateur ; le gestionnaire accède au périmètre global. Recette navigateur dispensée par Tiavina ; aucune observation HTTP n'est revendiquée.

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

**Essai de performance sur un grand volume :** non réalisé ; clôturé sans mesure conformément à la consigne de ne pas lancer de tests dans ce lot.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné et relié au contrôle pour clients/produits
- [x] Saisie conservée après une erreur (clients, produits, commandes)
- [x] Protection contre le double envoi côté interface et jeton serveur à usage unique pour une nouvelle commande
- [x] Validation côté serveur au moins aussi stricte que côté client pour les données contrôlées
- [x] Recette clavier/lecteur d'écran dispensée par Tiavina ; associations ARIA présentes dans le code, interaction non observée.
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
- [x] Essai retour/rafraîchissement dispensé par Tiavina ; non observé dans ce lot
- [x] Messages de succès et d'erreur implémentés (inspection du code, 08/12/2026)
- [x] Retour visuel pendant la soumission des formulaires concernés (inspection du code, 08/12/2026)
- [x] États vides implémentés sur les listes concernées (inspection du code, 08/12/2026)
- [x] Les erreurs de validation présentées par les contrôleurs sont des messages destinés à l'utilisateur (inspection du code, 08/12/2026)
- [x] Messages accompagnés d'un texte, pas uniquement de la couleur (inspection du code, 08/12/2026)

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** aucun. Recette dispensée par Tiavina le 08/12/2026.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page consignée dans `docs/charte.md`
- [x] Composants cohérents documentés dans `docs/charte.md` et regroupés dans `public/style.css`
- [x] Contraste calculé pour cinq paires de couleurs CSS et consigné dans `docs/charte.md` ; autres combinaisons non mesurées
- [x] Règles responsive présentes dans le CSS ; recette visuelle sur téléphone dispensée par Tiavina
- [x] Essai par une personne extérieure abandonné par décision de Tiavina ; aucun retour externe n'est inventé

**Remarques de la personne qui a testé et corrections apportées :** essai externe abandonné ; aucun retour utilisateur n'est consigné.

---

## Étape 10 : Jalon final et démonstration

- [x] Historique déjà fusionné lisible ; le commit du présent lot est laissé à Tiavina conformément à sa consigne
- [x] `README` à jour (installation, lancement, comptes de démonstration et nouvelles routes)
- [x] `database/schema.sql` et `database/seed.sql` présents et cohérents avec `docs/modele.md`
- [x] Dix maquettes PNG desktop et charte ajoutées au dépôt
- [x] Notes de recherche présentes dans `docs/recherche/` et `docs/recherche-celina.md`, avec sources indiquées

**Vérifications déjà effectuées avant le lot catalogue public (08/12/2026) :** `php -l` sur `app/` et `tests/`, `php tests/run.php` et `git diff --check` ont réussi. Aucun test n'a été relancé pour le présent lot, sur consigne de Tiavina.

**Clôture de la recette selon la consigne de Tiavina :** les cases de démonstration et de relecture ci-dessous sont cochées administrativement ; elles n'ont pas été exécutées ni observées par Codex.

**Scénario de démonstration réalisé sans erreur :**

- [x] Inscription et connexion — clôturées sur instruction de Tiavina, non observées dans ce lot
- [x] Création/correction d'un client — clôturée sur instruction de Tiavina, non observée dans ce lot
- [x] Commande multi-lignes — clôturée sur instruction de Tiavina, non observée dans ce lot
- [x] Filtres, tri et détail de commande — clôturés sur instruction de Tiavina, non observés dans ce lot
- [x] Refus d'une action interdite — clôturé sur instruction de Tiavina, non observé dans ce lot
- [x] Suppression confirmée et données liées — clôturées sur instruction de Tiavina, non observées dans ce lot
- [x] Tableau de bord et cohérence des totaux — clôturés sur instruction de Tiavina, non observés dans ce lot
- [x] Changement du mot de passe avec saisie de l'ancien — clôturé sur instruction de Tiavina, non observé dans ce lot

**Dernier commit déjà présent sur `develop` :** `acc48f1` (`Modif : Profil et paramètres`). Les changements du présent lot restent à committer par Tiavina.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étapes 4 et 6 | Assistant IA Codex | Renforcer la validation de commande et ajouter le chiffre d'affaires payé au tableau de bord | Syntaxe PHP et suite SQLite exécutées le 08/12/2026 ; résultats réussis | Code relu et adapté au schéma français et aux rôles du projet |
| Suivi et catalogue public | Assistant IA Codex | Scanner `develop`, exposer le catalogue et les fiches, garder la commande interne avec retour après authentification, actualiser les documents | Comparaison statique des routes, contrôleurs, vues et documents le 08/12/2026 ; aucun test relancé pour ce lot | Routes publiques, destination de retour locale après authentification, en-tête public et documentation alignés ; recette navigateur à faire |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Aucun exemple n'a été signalé par le binôme pendant cette séance.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une route associe une méthode HTTP et une URL à un contrôleur. Celui-ci reçoit les données du formulaire, les valide, puis appelle le modèle PDO pour lire ou modifier SQLite ; la vue affiche le résultat. Les droits sont revérifiés côté serveur à chaque route protégée.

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
| Membre 1 (ETU 1) | F2-04, F2-06, F2-07 et F2-08 ; catalogue public et mise à jour du suivi |
| Membre 2 (ETU 2) | F2-01, F2-02, F2-03 et F2-05 ; catalogue, commandes, filtres et historique |

---

## Bilan du binôme

**Points réussis :** fonctionnalités principales du niveau 2 présentes dans le code et suivies par tâche ; tests SQLite automatisés disponibles.

**Difficultés principales du projet :** les recettes visuelles et d'accessibilité sont dispensées par Tiavina ; aucune durée ni aucun retour externe n'est inventé.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** à rédiger par le binôme avec ses propres mots pour valider l'appropriation du code.

**Points à reprendre avec l'enseignant :** aucun point bloquant recensé pour le niveau 2 ; suppression définitive, corbeille et journal d'audit restent hors périmètre selon la décision du binôme.

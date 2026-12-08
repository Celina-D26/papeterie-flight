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

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | En cours | — |
| 2 | Commandes et lignes de commande | Terminé* | Date exacte non consignée |
| 3 | Tri, recherche et filtres | En cours | — |
| 4 | Formulaires complets | En cours | — |
| 5 | Suppression logique et suppression définitive | En cours | — |
| 6 | Tableau de bord | En cours | — |
| 7 | Profil et paramètres | Terminé* | Date exacte non consignée |
| 8 | Navigation et retours à l'utilisateur | En cours | — |
| 9 | Design finalisé | En cours | — |
| 10 | Jalon final et démonstration | En cours | — |

> `Terminé*` signifie que les fonctions principales correspondantes sont présentes et couvertes en partie par les tests SQLite ; une recette visuelle et fonctionnelle dans le navigateur reste à faire. Les étapes 1, 3, 4, 5, 6, 8 et 9 restent en cours pour les raisons précisées ci-dessous. Les dates exactes de réalisation n'étant pas consignées, elles ne sont pas inventées.

**État mis à jour le 08/12/2026 :** le catalogue possède une fiche produit dédiée ; commandes multi-lignes, historique des prix et transitions de statut sont couverts par les tests SQLite. Les listes ont recherche, filtres, tri, pagination et délai de recherche. Les suppressions logiques sont en place ; suppression définitive et corbeille sont hors niveau 2 selon la décision du binôme (voir F2-05). Le tableau de bord inclut désormais le chiffre d'affaires des commandes payées de la période, avec restriction par utilisateur. Le profil et la protection contre la modification de rôle sont testés. Les recettes navigateur, clavier/lecteur d'écran, mobile/contraste et démonstration par rôle restent à réaliser.

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `categories` et `produits` ajoutées au schéma | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Liste des produits avec leur catégorie | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Détail d'un produit | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |
| Droits : lecture pour les employés, écriture pour le gestionnaire | [x] | Présent dans le dépôt (date non consignée) | ETU 2 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [ ] | … | … |
| Création d'une commande avec plusieurs lignes | [ ] | … | … |
| Prix unitaire copié dans la ligne (`unit_price`) | [ ] | … | … |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ ] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [ ] | … | … |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [ ] | … | … |
| Recherche textuelle avec délai de déclenchement | [ ] | … | … |
| Filtres (statut, date, catégorie) | [ ] | … | … |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ ] | … | … |
| Message clair quand aucun résultat ne correspond | [ ] | … | … |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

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

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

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
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Vérifications locales du 08/12/2026 :** `php -l` a réussi sur les fichiers PHP modifiés et `php tests/run.php` s'est terminé par « Tous les tests ont réussi ». La recette visuelle par rôle et la démonstration complète restent à faire dans un navigateur.

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …

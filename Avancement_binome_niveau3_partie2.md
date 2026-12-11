# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [ ] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [ ] Vérification de l'adresse e-mail fonctionnelle
- [ ] Journal des actions sensibles consultable par l'administrateur
- [ ] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé | 11/12/2026 |
| 3 | Préférences de l'utilisateur | À faire | … |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | ETU 1 (`/corbeille`, clients et produits dont `supprime_le` est rempli ; le projet utilise `supprime_le`, nom français de `docs/modele.md`) |
| Restauration d'un élément | [x] | 11/12/2026 | ETU 1 (bouton « Restaurer », gestionnaire et administrateur) |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU 1 (403 pour les autres rôles ; refusée si des commandes se rattachent à l'élément) |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU 1 (actions `client_restaure`, `produit_restaure`, `client_supprime_definitif`, `produit_supprime_definitif`) |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU 1 (voir ci-dessous) |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

**En bref :** restaurer un client ne restaure que le client. Ses commandes n'ont jamais disparu, donc il n'y a rien d'autre à remettre.

Pourquoi : quand on « supprime » un client ou un produit, on ne l'efface pas vraiment. On remplit seulement la colonne `supprime_le`, ce qui le cache des listes. Ses commandes restent intactes et visibles dans l'historique. Restaurer, c'est juste vider cette colonne : l'élément revient comme avant, avec le même prix et le même stock pour un produit.

Exemple : on supprime le client « Soa » qui a 3 commandes. Ses 3 commandes restent visibles. On le restaure : « Soa » réapparaît dans la liste, avec ses 3 commandes, et rien d'autre n'a changé.

Pour la suppression définitive (administrateur seulement), la règle est : **un élément déjà utilisé dans une commande ne peut pas être effacé**, sinon l'historique des ventes perdrait son client ou son produit. Il reste dans la corbeille. Seuls les éléments jamais utilisés (par exemple un client créé par erreur) peuvent être effacés pour de bon.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

**En bref :** non, la corbeille se vide à la main, pas automatiquement.

Pourquoi :

- Effacer pour de bon est **irréversible** : on ne peut plus rien récupérer. Un vidage automatique risque d'effacer, sans que personne le décide, un élément qu'on voulait garder (par exemple un client supprimé par erreur et que l'on cherche trois mois plus tard).
- Un vidage automatique ne laisse **pas de trace d'auteur** dans le journal : on ne saurait pas qui a décidé.
- De toute façon, la plupart des éléments de la corbeille ont des commandes et **ne pourraient pas être effacés**.

Choix retenu : seul l'administrateur vide la corbeille, élément par élément, avec une confirmation, et l'action est écrite dans le journal. Si la corbeille devient trop grande un jour, on pourra ajouter un délai automatique (par exemple 30 jours) en notant chaque purge dans le journal.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 11/12/2026 | ETU 2 (seuil fixe de 10 unités, constante `Produit::STOCK_BAS`) |
| Alerte de commandes en retard | [x] | 11/12/2026 | ETU 2 (constante `Commande::JOURS_RETARD` = 3 jours) |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | ETU 2 (bloc « Alertes » en haut du tableau de bord : icône + type en gras + phrase ; la couleur n'est qu'un renfort) |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU 2 (`/produits?stock=bas` et `/commandes?retard=1`, le filtre est conservé dans la pagination) |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU 2 (deux `SELECT COUNT(*)` ; aucun tri ni comptage en PHP) |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : **valeur fixe de 10 unités pour tous les produits** (constante `Produit::STOCK_BAS`). Un produit est en stock bas si `stock < 10`. Valeur fixe choisie car la table `produits` n'a pas de colonne « seuil » et qu'un seul chiffre est simple à expliquer et à changer en un seul endroit. Limite : un produit vendu en grande quantité et un produit rare ont le même seuil ; un seuil par produit serait une amélioration possible.
- Critère d'une commande en retard : **une commande au statut `en_cours` créée il y a plus de 3 jours** (constante `Commande::JOURS_RETARD`). Une commande payée ou annulée n'est jamais en retard. L'utilisateur ne voit que le retard de ses propres commandes, le gestionnaire voit celui de toutes les commandes.

Le même texte SQL sert à compter l'alerte et à filtrer la liste (`Commande::conditionRetard()`), donc le nombre affiché dans l'alerte est toujours égal au nombre de lignes de la liste ouverte par le lien.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT COUNT(*)
FROM produits
WHERE supprime_le IS NULL   -- on ignore les produits à la corbeille
  AND stock < :limite;      -- :limite = 10 (Produit::STOCK_BAS)
```

Requête de l'alerte de commandes en retard (pour information) :

```sql
SELECT COUNT(*)
FROM commandes
WHERE statut = 'en_cours'
  AND date(cree_le) <= date('now', '-3 days');
-- pour un utilisateur simple : AND utilisateur_id = :utilisateur
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [ ] | … | … |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [ ] | … | … |
| Activation et désactivation des notifications | [ ] | … | … |
| Préférences enregistrées côté serveur | [ ] | … | … |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ ] | … | … |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

…

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | … | … |
| Saisie du formulaire conservée après l'échec | [ ] | … | … |
| Bouton pour réessayer | [ ] | … | … |
| Détection de l'état en ligne ou hors ligne | [ ] | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

…

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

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

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …

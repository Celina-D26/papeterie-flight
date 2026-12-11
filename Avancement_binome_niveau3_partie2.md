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
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | En cours (relecture téléphone à faire) | 11/12/2026 |
| 6 | Jalon final du niveau 3 et démonstration | En cours (commit final et essai en navigateur à faire) | 11/12/2026 |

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
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | ETU 1 (table `preferences_utilisateur` : une ligne par personne, avec `langue`, `notifications`, `modifie_le`) |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | ETU 1 (français et anglais : menu, tableau de bord, alertes, statuts, profil) |
| Activation et désactivation des notifications | [x] | 11/12/2026 | ETU 1 (case à cocher ; effet réel : e-mail simulé quand le statut d'une de ses commandes change) |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | ETU 1 (base de données, aucun cookie ; langue vérifiée contre une liste autorisée) |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | ETU 1 (relues dans la base à chaque page) |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

**En bref :** un fichier par langue (`app/lang/fr.php` et `app/lang/en.php`), qui contiennent chacun une liste « clé → texte », et une petite fonction `t('clé')` pour afficher le bon texte.

Exemple : `t('menu.deconnexion')` affiche « Déconnexion » en français et « Log out » en anglais. Les textes avec des valeurs utilisent des trous : `t('accueil.ce_mois', ['n' => 3])` donne « +3 ce mois-ci » ou « +3 this month ».

Pourquoi ce choix :

- **Un seul endroit par langue :** pour corriger ou ajouter une traduction, on ouvre un fichier, on ne cherche pas dans toutes les pages.
- **Ajouter une langue = ajouter un fichier** (par exemple `mg.php`) et une ligne dans `langues_disponibles()`. Le reste du code ne change pas.
- **Sans erreur possible :** si une clé manque dans une langue, la fonction retombe sur le français, puis sur le nom de la clé ; la page ne plante jamais. Un test automatique vérifie que chaque texte français a sa traduction anglaise.
- **Pas de bibliothèque :** une fonction de 15 lignes suffit pour deux langues, c'est facile à expliquer.

Autres choix :

- **Où est lue la langue :** à chaque page, depuis la base (jointure dans `exiger_connexion()`), pas depuis un cookie. C'est ce qui permet de retrouver ses préférences sur un autre navigateur, et un changement s'applique tout de suite.
- **Langue des e-mails :** la notification est écrite dans la langue du destinataire, pas dans celle de la personne qui change le statut.
- **Valeurs par défaut :** sans ligne en base, la personne est en français avec les notifications activées.
- **Sécurité :** la langue reçue du formulaire est comparée à la liste autorisée (une valeur inconnue ou piégée est refusée et rien n'est enregistré) ; le formulaire a un jeton CSRF.
- **Notification, règles :** l'e-mail part seulement si les notifications sont activées, si la personne n'est pas celle qui fait le changement et si son adresse e-mail est vérifiée.
- **Limite connue :** seuls les libellés principaux sont traduits. Les autres pages (clients, produits, commandes, formulaires) et les messages d'erreur du serveur restent en français.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU 2 (bandeau en haut de page, dans la langue choisie ; message différent pour « hors connexion », « serveur injoignable » et « serveur trop lent ») |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU 2 (le formulaire est envoyé avec `fetch` : la page n'est pas quittée tant que le serveur n'a pas répondu, donc rien n'est effacé) |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU 2 (bouton « Réessayer » dans le bandeau : renvoie le même formulaire) |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU 2 (événements `offline` et `online` du navigateur, plus un délai maximum de 15 s pour détecter un serveur qui ne répond plus) |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU 2 (jeton unique dans les formulaires de création de commande, client et produit ; un rejeu renvoie vers la fiche déjà créée) |

Formulaires concernés : création et modification d'un client, d'un produit, et saisie d'une commande (attribut `data-reseau`). Les autres formulaires (profil, suppression, changement de statut) gardent l'envoi normal.

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

**À faire à la main dans le navigateur (Firefox ou Chrome) :**

1. Ouvrir `/clients/nouveau` et remplir le formulaire sans l'envoyer.
2. Ouvrir les outils du navigateur (`F12`), onglet **Réseau**, et choisir **Hors connexion** (« Offline »).
3. Cliquer sur « Ajouter ce client ». Résultat attendu : un bandeau rouge « Vous êtes hors connexion… », la saisie toujours là, aucun envoi.
4. Remettre le réseau en ligne : le bandeau devient vert « Connexion rétablie ». Cliquer sur **Réessayer** : le client est créé une seule fois.
5. Refaire avec la commande (`/commandes/nouvelle`) et vérifier que le stock ne baisse qu'une fois.

Résultat constaté par les tests automatiques (réalisés par ETU 2 le 11/12/2026) :

- **Logique du navigateur** (faux navigateur jsdom, 5 scénarios, tous réussis) : hors connexion, aucune requête n'est envoyée, le message et le bouton « Réessayer » s'affichent, la saisie est conservée ; une requête qui échoue réactive le bouton d'envoi avec son texte d'origine ; le réessai renvoie le **même jeton unique** ; trois clics rapides n'envoient qu'une requête ; un serveur trop lent déclenche le message « trop de temps » ; l'événement `offline` affiche le bandeau.
- **Serveur** (envois HTTP répétés avec le même formulaire) : un client, un produit ou une commande envoyé 2 ou 3 fois avec le même jeton n'est créé qu'**une fois** ; les envois suivants renvoient (303) vers la même fiche ; le stock d'un produit commandé n'est décrémenté qu'une fois (237 → 235 pour une commande de 2) ; un jeton inventé ou absent est refusé (409).
- **Limite honnête de ces tests :** ils n'ont pas été faits dans un vrai navigateur avec la coupure réseau des outils de développement ; l'étape 5 de la méthode ci-dessus reste à faire à la main avant la démonstration.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

**En bref :** quand le réseau coupe, on ne sait pas si le serveur a reçu la demande. S'il l'a reçue et traitée, mais que sa réponse s'est perdue, réessayer ressemble à une demande toute neuve et crée une deuxième commande.

- **Exemple :** vous cliquez sur « Enregistrer la commande », le serveur la crée, mais la réponse n'arrive jamais. Vous voyez « échec » et vous recliquez : sans protection, deux commandes existent et le stock est décrémenté deux fois.
- **La solution :** chaque formulaire de création reçoit, à son ouverture, un **jeton unique** (un code aléatoire à usage unique). Le serveur l'accepte une seule fois ; si le même jeton revient, il ne crée rien et renvoie vers ce qui a déjà été créé.
- **Résultat :** réessayer est toujours sans danger, puisque « Réessayer » renvoie exactement le même formulaire, avec le même jeton.

---

## Étape 5 : Contrôle qualité final

*Étape de vérification commune : aucune fonction n'est attribuée à un membre en particulier.*

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git — historique relu : aucune clé, aucun jeton, aucun mot de passe SMTP ; `.env` et `database/emails.log` sont ignorés. Seul l'ancien code d'entreprise figure dans d'anciens commits : il doit être changé.
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences) — `php tests/droits.php` : 246 contrôles, 50 routes, 4 profils, tous réussis. Test de mutation : ouvrir `/admin/journal` à tout connecté fait échouer le test.
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur — 11 tables, intégrité ok, 0 violation de clé étrangère, 3 comptes vérifiés, initialisation répétée sans erreur.
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur — **à faire à la main**
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README` (tableau « État du projet »)
- [x] (Optionnel) Tests automatisés sur les parcours critiques — `php tests/run.php` : 148 contrôles « OK » ; `php tests/droits.php`

**Faiblesses connues du projet, expliquées honnêtement :**

- **Code d'entreprise** : l'ancien est resté dans l'historique Git ; il faut le changer.
- **Corbeille** limitée aux clients et aux produits ; **seuils d'alerte** fixes (stock 10, retard 3 jours).
- **Traduction partielle** : français et anglais, mais pas tous les textes.
- **Perte de connexion** gérée sur 3 formulaires seulement (client, produit, commande).
- **Tests** : aucun test en vrai navigateur ni sur téléphone ; `tests/droits.php` n'exécute pas les écritures des POST autorisés.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

*Étape de vérification commune : aucune fonction n'est attribuée à un membre en particulier.*

- [ ] Dépôt Git propre, avec un historique de commits lisible — après le commit final
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour — vérifiés avec une base neuve
- [x] Note de recherche complète, sources incluses (`docs/recherche-niveau3.md`)

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

Chaque point a été rejoué par requêtes HTTP (`curl`), tests PHP et, pour la perte de connexion, jsdom. **Pas encore rejoué à la main dans un vrai navigateur** : à refaire avant la soutenance.

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Front | GitHub Copilot (MAI Code 2 Flash) | Mettre en forme les écrans de la partie 2 : corbeille, alertes, préférences et perte de connexion | Vérification des pages, des liens, des traductions, des tests HTTP et des scénarios jsdom | Mise en forme des écrans, ajustement des textes, boutons, bandeaux et styles ; les règles métier, requêtes SQL et contrôles côté serveur restent réalisés par les membres |
| Front | GitHub Copilot (MAI Code 2 Flash) | Ajouter la logique JavaScript de conservation de la saisie, réessai et blocage des envois multiples | Tests jsdom des 5 scénarios réseau et tests HTTP avec répétition du même jeton unique | Correction de la logique d’interface avec `fetch` ; les jetons uniques, les écritures en base et les droits restent réalisés côté back par les membres |
| Correction | GitHub Copilot (MAI Code 2 Flash) | Corriger une erreur ou une incohérence repérée dans l’interface pendant la mise au point | Relecture de la page concernée, rechargement de l’application et nouvelle exécution des tests concernés | Application de la correction après vérification, sans remplacer les règles ou contrôles écrits côté back |
| Contrôle qualité | GitHub Copilot (MAI Code 2 Flash) | Aider à relire les résultats des tests et à distinguer les validations réelles des limites restantes | Exécution de `php tests/run.php`, `php tests/droits.php` et lecture des limites | Reformulation honnête : jsdom ne remplace pas un test manuel dans un vrai navigateur sur téléphone ou ordinateur |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

 L’erreur possible a été repérée en séparant les tests jsdom des essais manuels : les tests jsdom valident la logique du navigateur simulé, mais pas une coupure réseau réelle avec les outils de Firefox ou Chrome. Il reste donc à refaire le parcours sur appareil réel avant de considérer cette partie comme entièrement validée.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Lors d’une perte de connexion, on ne sait pas toujours si le serveur a reçu une demande. Si elle a été reçue puis que la réponse est perdue, réessayer peut créer un doublon. Pour éviter cela, le formulaire renvoie le même jeton unique : le serveur accepte une seule création puis redirige vers l’élément déjà créé, même si le client essaie plusieurs fois.

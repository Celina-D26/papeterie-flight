# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Anjaranomena Tiavina |
| ETU 1 (numéro étudiant de tiavinax) | 3955 |
| Membre 2 (nom, prénom) | LOVASOA Celina |
| ETU 2 (numéro étudiant du Celina-26) | 4372 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | papeterie-flight |
| Adresse du dépôt Git | https://github.com/tiavinax/papeterie-flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

> `Terminé*` signifie que les écrans et fonctions sont implémentés et testés sur SQLite; la recette visuelle dans un navigateur reste à faire. La récupération du mot de passe par e-mail attend la configuration d’un service d’envoi. La démonstration et la relecture croisée restent à réaliser par le binôme.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 15:34 |
| 2 | Environnement installé | Terminé | 07/12/2026 15:49 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 15:35 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 16:20 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | Terminé | 07/12/2026 |
| 7 | Authentification et rôles | Terminé* | 07/12/2026 |
| 8 | Maquettes et retours visuels | Terminé* | 07/12/2026 |
| 9 | Jalon de fin de séance | Terminé |  08/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** organisation commune du dépôt et définition des règles Git ; les contributions individuelles détaillées sont récapitulées plus bas selon les fichiers de tâches.

**Difficultés rencontrées :** aucune difficulté particulière n'est consignée dans les éléments disponibles.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.3.6)
- [x] Composer installé (version : 2.7.1)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** PHP 8.3.6, Composer 2.7.1 et `pdo_sqlite` sont indiqués comme installés dans le suivi. Aucune difficulté d'installation n'est consignée.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

1. Le navigateur envoie une requête HTTP, reçue par `public/index.php`, qui charge Flight et les routes.
2. Flight compare la méthode et l'adresse aux routes déclarées, puis exécute la fonction correspondante.
3. Cette fonction produit la réponse (texte, vue ou 404 si aucune route ne correspond), renvoyée au navigateur.

La route d'accueil affichait d'abord le message « Hello Papeterie ! ». L'application actuelle utilise le même chemin navigateur → `public/index.php` → route Flight → contrôleur → vue/réponse.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| S'inscrire, se connecter | Oui | Oui | Oui | Oui |
| Voir, créer, modifier les clients | Non | Oui | Oui | Non |
| Supprimer un client | Non | Non | Oui | Non |
| Voir les produits | Non | Oui | Oui | Non |
| Gérer produits et catégories | Non | Non | Oui | Non |
| Saisir une commande | Non | Oui | Oui | Non |
| Tableau de bord | Non | Oui (ses commandes) | Oui | Non |
| Gérer comptes et rôles | Non | Non | Non | Oui |
| Modifier son profil | Non | Oui | Oui | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | Jamais en clair. On enregistre une empreinte à sens unique, calculée par un algorithme lent (bcrypt, Argon2id) avec un sel unique. En PHP : `password_hash()` puis `password_verify()`. SHA-256 seul est trop rapide. | https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; https://www.php.net/manual/fr/function.password-hash.php |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ? | L'authentification vérifie l'identité, l'autorisation vérifie le droit de faire une action. Les droits se vérifient côté serveur, à chaque requête. Masquer un bouton ne suffit pas. | https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts (vérifiée dans `tests/run.php` avec SQLite en mémoire)
- [x] Connexion PDO fonctionnelle (`pdo_sqlite`)

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

utilisateurs, clients, categories, produits, commandes, lignes_commande. Clé primaire `id` sur chaque table, e-mail utilisateur et nom de catégorie uniques. Suppression logique (`supprime_le`) pour les clients et les produits, afin de conserver l'historique. Prix en ariary (entiers), copiés dans les lignes de commande.

Les clés étrangères utilisent `ON DELETE RESTRICT` pour éviter de supprimer un enregistrement encore lié. Les rôles et statuts sont limités à des valeurs autorisées ; prix et stock sont supérieurs ou égaux à zéro, et la quantité d'une ligne est strictement positive.

**Difficultés rencontrées :** aucune difficulté de schéma n'est documentée. La récupération du mot de passe reste en attente d'un fournisseur e-mail ; la recette de l'interface est à faire dans le navigateur.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | Date non consignée | ETU 2 |
| Pagination | [x] | Date non consignée | ETU 2 |
| Détail | [x] | Date non consignée | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | Date non consignée | ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | Date non consignée | ETU 2 |
| Modification | [x] | Date non consignée | ETU 2 |
| Suppression avec confirmation | [x] | Date non consignée | ETU 2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

- Code séparé en trois parties : le modèle (`Client`) parle à SQLite, le contrôleur (`ClientController`) lit le formulaire et décide quoi faire, la vue (`app/views/clients/`) affiche la page.
- Validation faite côté serveur dans le contrôleur : nom obligatoire, e-mail valide, longueurs maximales. Les erreurs s'affichent sous chaque champ et la saisie est conservée.
- Requêtes SQL préparées (`prepare` / `execute`) : aucune valeur de l'utilisateur n'est collée dans le SQL. Les colonnes de tri viennent d'une liste autorisée.
- Suppression « logique » (`supprime_le`) pour garder l'historique des commandes. Identifiant inexistant : page 404.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription (code entreprise requis, rôle utilisateur attribué) | [x] | 08/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | Date non consignée | ETU 1 |
| Déconnexion | [x] | Date non consignée | ETU 1 |
| Protection des pages selon le rôle | [x] | Date non consignée | Binôme |
| Contrôle des droits sur chaque route | [x] | Date non consignée | Binôme |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

- Les tests automatisés `tests/run.php` vérifient les contrôles de rôle au niveau du middleware, le rechargement du rôle depuis SQLite et le rejet d'un jeton CSRF invalide.
- Les refus HTTP 403/404 sur les URL indiquées sont à confirmer en recette navigateur ; ne pas les considérer comme testés en HTTP sur la seule base des tests de modèles.

---

## Étape 8 : Maquettes et retours visuels

- [x] Dix maquettes desktop ajoutées dans `docs/maquettes/`
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Retour utilisateur après les actions (application serveur; pas de chargement asynchrone)

**Décisions de design prises (couleurs, polices, composants) :**

- Couleurs des maquettes : fond ivoire `#faf6ec`, encre bleu nuit `#14213d`, vert profond `#1f5e4a`, terre cuite `#b04a2f` pour les actions dangereuses. Elles sont déclarées une fois dans `public/style.css` (variables `--fond`, `--encre`, `--vert`, `--terre`).
- Police système sans-serif, sans bibliothèque externe.
- Composants réutilisés partout : menu latéral avec lien actif, fil d'Ariane, boutons, champs, badges (icône + texte, jamais la couleur seule), tableaux, alertes, état vide, pagination et boîte de dialogue.

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible (des modifications locales sont présentes au moment de cette mise à jour)
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [ ] Liste des clients affichée dans le navigateur depuis la base (les tests actuels vérifient le modèle SQLite, pas l'affichage HTTP)

**Adresse du dernier commit observé :** `c7273cedf66cec7b109a87280aaca8a281bba988` — fusion de `docs/audit` dans `develop` (08/12/2026). Ce n'est pas l'adresse d'un commit des changements locaux en cours.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | Non chronométrée | Audit du dépôt, documentation des fonctions/rôles et ajout du contrôle par code d'entreprise avant l'inscription | Recette navigateur, confirmer le code partagé à utiliser et valider l'évolution catalogue public/fiche/commande de l'étape 2 | Le code d'entreprise doit être défini hors du dépôt dans `PAPETERIE_CODE_ENTREPRISE`; recette HTTP non réalisée dans l'environnement actuel |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Authentification, rôles, navigation, profil/tableau de bord et recherche/documentation associés (selon `docs/todo/Tiavina.md`) |
| Membre 2 | Gestion des clients, produits, catégories et commandes, filtres et retours utilisateur (selon `docs/todo/Celina.md`) |

---

## Bilan du binôme

**Points réussis :** modèle SQLite en français, scripts de schéma et de données, séparation modèle/contrôleur/vue, contrôles de rôles côté serveur, tests SQLite et maquettes desktop sont présents.

**Difficultés principales du projet :** la récupération du mot de passe attend un service d'e-mail ; la recette navigateur et la validation visuelle/accessibilité restent à réaliser. L'inscription utilise maintenant un code d'entreprise partagé configuré dans l'environnement serveur.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** le navigateur demande une route HTTP ; le contrôleur valide les données reçues, le modèle exécute des requêtes préparées via PDO, puis la vue produit la réponse HTML. Les droits doivent être contrôlés côté serveur et les données liées protégées par les contraintes SQLite.

**Points à reprendre avec l'enseignant :** confirmer le périmètre de l'étape 2 (catalogue public et commande par visiteur ou catalogue public avec commande interne) et le niveau attendu pour la récupération e-mail et les rôles.

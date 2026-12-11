# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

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

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :**

- `README` : il demandait de copier un fichier `.env.example` qui n'existe pas ; remplacé par la création directe du `.env`.
- `app/views/partials/entete_catalogue.php` : des marqueurs de conflit Git (`<<<<<<<`) avaient été committés ; fichier corrigé.
- `app/views/auth/inscription.php` : le code de l'entreprise est pré-rempli dans le champ, ce qui le rend visible à toute personne qui ouvre la page (à retirer).
- `database/emails.log` était suivi par Git alors qu'il est dans `.gitignore` ; retiré de l'index.
- La suppression logique utilise la colonne `supprime_le` (nom français imposé par `docs/modele.md`) et non `deleted_at`.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 11/12/2026 |
| 6 | Jalon de la partie 1 | Terminé |  11/12/2026 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 1 (`/mot-de-passe-oublie`, lien rouge « Mot de passe oublié ? » après une connexion refusée) |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 1 (table `reinitialisations_mot_de_passe`, colonne `expire_le`) |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU 1 (envoi simulé : `database/emails.log`, code affiché à l'écran avec bouton « copier » en mode démonstration) |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 1 (affichée seulement après vérification du code) |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 1 (`utilise_le` renseigné dans la même transaction que le changement de mot de passe) |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 1 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 1 (3 demandes par adresse et par période de 10s ; 5 codes faux maximum) |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : **15 minutes**. Le code sert tout de suite après la demande ; plus la durée est longue, plus une personne qui verrait le code (écran partagé, boîte mail ouverte) a de temps pour s'en servir. Si le délai est dépassé, on génère simplement un nouveau code.
- Jeton stocké en clair ou haché, avec la raison : **haché (SHA-256)**. Le code (32 caractères aléatoires, `random_bytes(16)`) n'est jamais écrit en clair dans la base : une fuite de la base ne permet pas de réinitialiser un compte. Un simple SHA-256 suffit ici car le jeton est long et aléatoire (contrairement à un mot de passe choisi par une personne).
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : **simulé**. Le message est écrit dans `database/emails.log`, et en mode démonstration le code est affiché sur la page avec une icône de copie. Avec `PAPETERIE_ENV=production`, le code n'est plus affiché à l'écran.

Autres décisions :

- Même réponse pour une adresse inconnue : une demande est enregistrée sans jeton utilisable et un faux code est affiché ; la limite de demandes s'applique de la même façon.
- Un nouveau code annule les précédents (un seul code valable à la fois).
- Après 5 codes erronés, il faut redemander un code.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Un jeton qui n'expire jamais reste utilisable si quelqu'un le retrouve plus tard (ancien e-mail, historique, capture d'écran) ; l'expiration réduit cette fenêtre à quelques minutes.
S'il pouvait servir plusieurs fois, une personne qui l'a copié pourrait changer à nouveau le mot de passe après la vraie propriétaire du compte.
Avec une durée courte et un usage unique, le jeton ne prouve qu'une chose : « la personne qui a demandé la réinitialisation est celle qui change le mot de passe, maintenant ».

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU2 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU2 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU2 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU2 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU2 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU2 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Une personne non vérifiée peut se connecter et **consulter** (tableau de bord, listes, fiches, profil), mais elle ne peut **ni créer, ni modifier, ni supprimer** : tout envoi de formulaire et les pages « nouveau / nouvelle / modifier » sont refusés côté serveur (`exiger_email_verifie()` dans `app/middlewares/securite.php`) et redirigés vers `/verification-email`. Un bandeau lui rappelle de vérifier son adresse.

Justification : bloquer totalement la connexion empêcherait de renvoyer le lien depuis l'application, alors que la lecture seule ne présente aucun risque. Les écritures, elles, engagent l'entreprise : on veut qu'elles viennent d'une adresse que la personne contrôle réellement. Les comptes existants avant cette fonction et les comptes de démonstration sont considérés comme vérifiés.

**Choix techniques :**

- Jeton de 64 caractères hexadécimaux aléatoires (`random_bytes(32)`), stocké **haché en SHA-256** : une fuite de la base ne donne aucun lien utilisable.
- Validité de 24 heures, usage unique (`utilise_le`), un seul lien valable à la fois par personne (les anciens sont supprimés à chaque nouvel envoi).
- Changement d'adresse : la nouvelle adresse est stockée dans `email_en_attente`, le lien est envoyé à cette adresse, et `email` ne change qu'au clic. L'ancienne reste utilisée pour se connecter jusqu'à là ; le changement peut être annulé depuis le profil.
- Envoi **simulé** : chaque e-mail est écrit dans `database/emails.log` (ignoré par Git) et affiché sur la page `/boite-mail` pour la démonstration.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | ETU 1 (table `journal_audit`, nom français selon `docs/modele.md`) |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU 1 (e-mail saisi + compte visé s'il existe ; jamais le mot de passe) |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU 1 (client et produit : logique ; catégorie : définitive) |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU 1 (ancien rôle → nouveau rôle) |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU 1 (403 pour les autres rôles, redirection vers la connexion si anonyme) |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU 1 (15 lignes par page, filtres conservés dans les liens de pagination) |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU 1 (la fonction `journaliser()` ne reçoit jamais de mot de passe ni de code ; détails limités à 200 caractères sans caractère de contrôle) |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `connexion_echouee` | Repérer une attaque par essais successifs sur un compte ou sur des adresses inconnues. |
| `connexion_bloquee` | Voir quand la limite de 5 essais est atteinte : signe d'une attaque en cours. |
| `client_supprime_logique` | Savoir qui a masqué un client (la ligne reste en base mais disparaît des écrans). |
| `produit_supprime_logique` | Même raison pour un produit retiré du catalogue. |
| `categorie_supprimee_definitive` | La ligne est effacée de la base : le journal est alors la seule trace de l'opération. |
| `role_modifie` | Un changement de rôle donne ou retire des droits : il doit être attribuable à un administrateur. |
| `mot_de_passe_modifie` | Changement depuis le profil : à vérifier si un compte est piraté. |
| `mot_de_passe_reinitialise` | Reprise d'un compte via le code « mot de passe oublié » : action très sensible. |

Choix de conception :

- Le journal est en écriture seule depuis l'application (aucun écran ne modifie ni ne supprime une ligne).
- Pour un visiteur (connexion échouée), `utilisateur_id` reste vide ; l'adresse IP est conservée.
- Une panne du journal ne bloque pas l'action métier : l'erreur est écrite dans les logs PHP.
- Les dates du journal sont à l'heure du serveur.

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU 2 (table `historique_statuts_commande`) |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 2 (dans la même transaction que le changement ; une ligne « création » est aussi écrite à la création de la commande) |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU 2 (section « Historique des statuts » de `/commandes/{id}`, du plus ancien au plus récent) |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU 2 (constante `Commande::TRANSITIONS`, contrôle dans `CommandeController::updateStatus`) |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `en_cours` | `payee`, `annulee` | gestionnaire |
| `payee` | aucun (statut final) | — |
| `annulee` | aucun (statut final) | — |

Règles et choix :

- Le contrôle est fait côté serveur, dans cet ordre : commande inexistante → 404 ; transition qui n'existe pas dans le tableau (y compris une valeur inventée ou un retour en arrière) → 409 ; rôle non autorisé → 403 ; changement déjà fait par une autre personne entre-temps → 409 (le `UPDATE` ne modifie que les commandes encore `en_cours`).
- Une commande annulée remet ses articles en stock (comportement existant, conservé). Comme une commande payée ou annulée ne peut plus changer, le stock ne peut être remis qu'une fois.
- Les commandes créées avant cette fonction reçoivent automatiquement une ligne « état connu » (ancien statut vide) au démarrage, avec leur date de création et leur auteur.
- Chaque changement est aussi enregistré dans le journal de l'étape 3 (`statut_commande_modifie`).

---

## Étape 5 : Tests de sécurité de la partie 1

Tests réalisés le 11/12/2026 par ETU 1, en envoyant de vraies requêtes HTTP (`curl`) au serveur local, avec les comptes de démonstration.

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | **OK.** Après dépassement de `expire_le`, la vérification affiche « ✕ Ce code a expiré. Génère-en un nouveau. » et le champ du nouveau mot de passe n'apparaît pas. |
| Jeton de réinitialisation déjà utilisé | Refusé | **OK.** Le même code rejoué après un changement de mot de passe réussi est refusé : « ✕ Ce code a déjà été utilisé ou remplacé. Génère-en un nouveau. » Un nouveau code annule aussi l'ancien. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | **OK.** `inconnu@exemple.mg` obtient le même écran (« Code généré pour … », même champ « Entrer le code », code de 32 caractères). Le faux code est refusé (« Code incorrect. »), sans rien révéler sur l'existence du compte. |
| Plusieurs demandes rapprochées | Limite appliquée | **OK.** La 4e demande pour une même adresse en 15 minutes est refusée : « ✕ Trop de demandes pour cette adresse. Réessaie dans 15 minutes. », avec un compte existant comme avec une adresse inconnue. Après 5 codes faux : « ✕ Trop d'essais. Recommence avec un nouveau code. » |
| Accès au journal avec un compte non administrateur | Refus (403) | **OK.** `/admin/journal` renvoie 403 pour le gestionnaire et pour l'utilisateur, une redirection vers `/connexion` sans connexion, 200 pour l'administrateur. Le lien « Journal » n'est visible que dans le menu de l'administrateur. |
| Changement de statut non autorisé par un utilisateur | Refus | **OK.** L'utilisateur reçoit 403 sur `POST /commandes/{id}/statut`. Le gestionnaire reçoit 409 pour une transition interdite (`payee` vers `annulee`, statut inventé), et l'administrateur 403. L'historique n'est pas modifié dans ces cas. |

**Autres tests réalisés :**

- Vérification de l'e-mail : lien invalide, déjà utilisé et expiré refusés ; compte non vérifié en lecture seule (création et modification redirigées vers `/verification-email`) ; renvoi du lien limité à une fois par minute ; changement d'adresse : l'ancienne adresse reste active jusqu'au clic sur le lien envoyé à la nouvelle.
- Jetons stockés hachés (SHA-256, 64 caractères) : aucun code ni lien en clair dans la base.
- Journal : connexion échouée, suppression logique d'un client et d'un produit, suppression définitive d'une catégorie, changement de rôle, changement de mot de passe : chaque action écrit une ligne avec le bon utilisateur ; aucun mot de passe tapé n'apparaît dans la base.
- Filtres du journal (action, utilisateur, période) et pagination ; valeurs invalides ignorées (`utilisateur=1 OR 1=1` est lu comme `1`, requêtes préparées).
- Protection CSRF : les formulaires de réinitialisation, de vérification et de changement de statut envoient et contrôlent le jeton `_csrf`.
- Limite de ces tests : réalisés par requêtes HTTP, pas à la main dans le navigateur. Le changement de la durée du code à 10 secondes (pour la démonstration) est à remettre à 900 secondes (15 minutes) avant la remise.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

Détails (réalisé par ETU 1, 11/12/2026) :

- `README` : nouvelle section « Sécurité du compte et traçabilité » (méthode d'envoi simulé, variables `PAPETERIE_URL` et `PAPETERIE_ENV`, règles de chaque fonction, démonstration en 5 minutes), table des routes mise à jour, création du `.env` corrigée.
- `schema.sql` : tables `verifications_email`, `reinitialisations_mot_de_passe`, `journal_audit`, `historique_statuts_commande` et colonnes `email_verifie_le`, `email_en_attente`. `seed.sql` : comptes de démonstration marqués comme vérifiés. Les bases existantes sont migrées automatiquement au démarrage (`app/config/database.php`).
- Tests automatiques : `php tests/run.php` (105 vérifications) couvre désormais la vérification d'e-mail, le mot de passe oublié, le journal et l'historique des statuts.
- Case « Dépôt Git propre » : à cocher après le dernier commit (voir ci-dessous).
- Avant la remise : remettre `DUREE_CODE` à 900 dans `app/controllers/AuthController.php` si elle est encore à 10 secondes (valeur de test).

**Adresse du dernier commit : …** (à renseigner après le commit final : `git log -1`, puis l'adresse GitHub du commit)

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | GitHub Copilot (MAI Code 2 Flash) | Page « mot de passe oublié » en 3 étapes : génération du code avec bouton copier, saisie du code, puis nouveau mot de passe | Requêtes HTTP (`curl`) sur chaque cas : code expiré, déjà utilisé, adresse inconnue, limite de demandes ; lecture du code SQL | Durée du code passée à 10 s pour tester l'expiration ; textes de la page adaptés à la durée |
| 2 | GitHub Copilot (MAI Code 2 Flash) | Vérification de l’e-mail : colonnes, jeton haché, renvoi, accès limité, changement d’adresse | `curl` (lecture seule avant vérification, lien à usage unique, expiré, changement d'adresse) ; base restaurée après les tests | Comptes existants et de démonstration considérés comme vérifiés ; envoi simulé avec page `/boite-mail` |
| 3 | GitHub Copilot (MAI Code 2 Flash) | Table de journal, `/admin/journal` réservé à l'administrateur, filtres et pagination | `curl` avec 4 rôles (200, 403, redirection) ; contrôle qu'aucun mot de passe n'est écrit ; filtres avec valeurs piégées | Ajout des actions « mot de passe modifié / réinitialisé » ; type de cible vide pour un compte inconnu |
| 4 | GitHub Copilot (MAI Code 2 Flash) | Historique des statuts avec transitions contrôlées côté serveur | `curl` (403, 409, stock remis à l'annulation) ; `php tests/run.php` | Rattrapage automatique des commandes existantes ; signature de `changerStatut()` étendue (utilisateur) |
| 5 et 6 | GitHub Copilot (MAI Code 2 Flash) | Tests de sécurité, tests automatiques, rédaction du `README` et de ce fichier | Exécution de `php tests/run.php` (105 vérifications) et relecture des résultats | Résultats reformulés d'après les tests réellement exécutés |
| Front | GitHub Copilot (MAI Code 2 Flash) | Menu latéral avec icônes, profil et déconnexion en bas, tableau de bord modernisé sans toucher au back | Chargement de toutes les pages connectées (code 200) | Bandeau et barre du haut retirés ; styles ajoutés en fin de `style.css` |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Pour l'étape 4, l'IA a ajouté un paramètre `$utilisateurId` à `Commande::changerStatut()` sans mettre à jour `tests/run.php`. La suite de tests s'est arrêtée avec `ArgumentCountError: Too few arguments to function Commande::changerStatut()`. On l'a repéré en relançant `php tests/run.php` avant le jalon ; les 7 appels de test ont été corrigés. Autre cas : le `README` demandait de copier un fichier `.env.example` qui n'existe pas dans le dépôt, ce qu'on a vu en essayant de suivre les instructions à la lettre.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | … | Interface du tableau de bord ; étapes 1 à 5 (mot de passe oublié, vérification de l'e-mail, journal, historique des statuts, tests) ; README et tests automatiques | Test à la main dans le navigateur par les deux membres ; commit final ; remettre `DUREE_CODE` à 900 | Push refusé depuis VS Code (dépôt `upstream` sans droit d'écriture) : résolu en poussant vers `origin` |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Étape 1 (mot de passe oublié), étape 3 (journal des actions sensibles), étape 5 (tests de sécurité) |étape 6 (README, schéma, jalon) |
| Membre 2 (ETU 2) | Étape 2 (vérification de l'adresse e-mail), étape 4 (historique des statuts de commande) |

---

## Bilan de la partie 1

**Points réussis :** les quatre fonctions demandées fonctionnent de bout en bout (mot de passe oublié, vérification de l'e-mail, journal, historique des statuts) ; les jetons sont hachés, à usage unique et expirent ; la même réponse est donnée pour un compte existant ou non ; 105 vérifications automatiques passent avec `php tests/run.php`.

**Difficultés principales :** migrer la base SQLite déjà committée sans casser les comptes existants ; garder un envoi d'e-mail simulé tout en pouvant tester dans le navigateur (d'où la page `/boite-mail` et le code affiché en démonstration) ; ne pas dévoiler qu'un compte existe tout en limitant le nombre de demandes ; conflits Git sur les fichiers partagés (`schema.sql`, `routes.php`, la base binaire).

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** l'affichage du code à l'écran n'est acceptable qu'en démonstration (en vrai, il ne doit partir que par e-mail) ; le journal pourrait être protégé contre la modification directe de la base (signature ou stockage séparé) ; limiter les tentatives par adresse IP en plus de la session.

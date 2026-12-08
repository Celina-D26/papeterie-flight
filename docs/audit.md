# Audit fonctionnel et ergonomique — Papeterie

**Date : 8 décembre 2026**  
**Périmètre :** dépôt après pull, documentation, code PHP/SQL et tests disponibles. Audit statique et essais de modèles SQLite ; pas de recette navigateur.  
**Références fonctionnelles :** `docs/pdf/Cahier_des_charges_application.pdf`, `docs/pdf/Besoins_fondamentaux_application.pdf` et les supports formulaires dans `docs/pdf/formulaire/`.

> Ce rapport décrit un état antérieur aux changements fusionnés dans `develop` le 08/12/2026 : transition de statut des commandes fiabilisée et catalogue rendu public. Les constats liés à ces deux points doivent être repris avant d'utiliser ce rapport comme audit de l'état actuel.

## Méthode et limites

### Vérifié pendant cet audit

- Lecture de `AGENTS.md`, `README.md`, `docs/`, contrôleurs, modèles, routes, vues, SQL, CSS, JavaScript et tests.
- `php -l` sur les fichiers PHP : aucune erreur de syntaxe.
- `php tests/run.php` : tous les tests fournis réussissent, notamment modèles SQLite, mots de passe, rôles et CSRF.
- En SQLite temporaire, `PapeterieDemo!2026` valide les trois comptes de démonstration avec leurs rôles attendus. La création d'un compte par le modèle donne le rôle `utilisateur` et un hachage vérifiable.

### Non vérifié

- Les parcours HTTP et les pages n'ont pas été testés : le serveur PHP intégré n'a pas pu écouter sur un port dans l'environnement d'audit. Les formulaires, le clavier et le rendu mobile ont été lus dans le code, pas essayés dans un navigateur.
- Le compte d'essai a été créé uniquement dans une base temporaire ; aucune inscription web n'a été soumise.
- Aucun calcul de contraste, test lecteur d'écran, test concurrent de commandes ni test téléphone n'a été réalisé.

Les constats issus du code ne sont donc pas présentés comme des parcours utilisateur réussis.

## 1. Résumé

L'application est un prototype riche : clients, produits, catégories, commandes, tableau de bord, profil, gestion de rôles, maquettes et tests automatisés sont présents. Les modèles SQLite et scénarios de tests sont les parties les mieux vérifiées. La recette réelle reste à faire dans un navigateur. Deux points sont prioritaires avant une démonstration multi-utilisateur : l'inscription connecte immédiatement tout nouveau compte, et l'annulation ne protège pas explicitement la transition de statut contre deux actions concurrentes (risque de restitution répétée ou d'erreur de concurrence).

### Cinq priorités

1. Rendre les changements de statut atomiques pour empêcher un retour de stock en double (AUD-01).
2. Durcir les cookies et le cycle de vie de session (AUD-02).
3. Recetter dans un navigateur les parcours et refus d'accès des quatre rôles (AUD-03).
4. Décider la politique d'inscription publique et d'activation des comptes (AUD-04).
5. Ajouter une protection serveur contre les doubles soumissions, surtout pour les commandes (AUD-05).

## 2. Parcours par rôle

Tableau établi depuis `app/config/routes.php` et les contrôleurs, pas une navigation HTTP observée.

| Rôle | Capacités réellement codées | Limites |
|---|---|---|
| Visiteur | Ouvrir connexion, inscription et page d'information du mot de passe oublié. | La récupération n'envoie pas d'e-mail. Les routes métier demandent une session. |
| Utilisateur | Tableau de bord limité à ses commandes ; consulter/créer/modifier clients ; voir produits ; créer et voir ses commandes ; modifier profil et mot de passe. | Pas de suppression client, de gestion du catalogue ni de changement de statut. Le modèle filtre les commandes par identifiant utilisateur. |
| Gestionnaire | Tableau de bord global ; gestion clients, produits, catégories ; voir les commandes de tous ; marquer payé/annuler ; profil. | Ne gère pas les rôles. Suppression clients/produits logique. |
| Administrateur | Lister les comptes, changer les rôles, modifier son profil. | L'accueil est une page simple ; les routes métier clients/produits/commandes ne lui sont pas ouvertes par les listes de rôles actuelles. Le dernier administrateur ne peut pas se retirer ce rôle. |

Les contrôles de route sont dans [app/config/routes.php](../app/config/routes.php#L49). Le middleware relit le compte et le rôle depuis SQLite ([securite.php](../app/middlewares/securite.php#L35)). Les réponses 403 et l'absence de fuite doivent encore être confirmées en HTTP.

## 3. Inscription et rôles

Le formulaire public ne demande pas de rôle ; `Utilisateur::creer()` attribue toujours `utilisateur`. Le contrôleur connecte ensuite automatiquement le compte ([AuthController.php](../app/controllers/AuthController.php#L84), [Utilisateur.php](../app/models/Utilisateur.php#L21)). Les changements de privilège se font via l'interface administrateur. C'est une bonne barrière contre l'envoi d'un rôle privilégié depuis le navigateur.

| Problème | Identifiant / gravité | Fichier et lignes | Reproduction | Correction proposée |
|---|---|---|---|---|
| Toute personne qui connaît le code d'entreprise partagé peut créer un compte employé `utilisateur`, lequel est connecté immédiatement. Le code ne confirme pas l'identité individuelle. | **AUD-04 — majeur** | [AuthController.php](../app/controllers/AuthController.php#L74), [routes.php](../app/config/routes.php#L18) | Saisir le code partagé, puis créer un compte ; le contrôleur ouvre ensuite une session. Flux lu dans le code ; non soumis en HTTP durant l'audit. | Garder le code privé, prévoir sa rotation s'il fuit et considérer une invitation individuelle ou la création admin si le risque devient trop élevé. Ne jamais accepter un rôle fourni par le formulaire. |
| Mot de passe oublié est une page informative, sans jeton ni envoi, alors que la fonctionnalité est demandée au cahier des charges. | **AUD-06 — majeur** (écart fonctionnel niveau 1) | [AuthController.php](../app/controllers/AuthController.php#L127), [routes.php](../app/config/routes.php#L24) | Ouvrir `/mot-de-passe-oublie` : le contrôleur ne fait qu'afficher une vue. | Implémenter un jeton aléatoire à usage unique, expirant, réponse générique et envoi e-mail ; ou afficher clairement la limite jusqu'à configuration d'un service. |
| Les identifiants de démonstration sont documentés et comprennent un compte administrateur. | **AUD-07 — majeur si accessible hors développement local** | [README.md](../README.md), section des comptes démo ; [seed.sql](../database/seed.sql#L1) | Initialiser une base vierge puis utiliser `admin@papeterie.test` / `PapeterieDemo!2026`. Le hachage a été vérifié localement ; login HTTP non testé. | Réserver ces identifiants au développement. Avant déploiement, retirer le compte démo ou imposer une rotation et bloquer son usage en production. |

Options de rôles : inscription libre au rôle le moins privilégié (simple, mais crée des comptes d'employé), invitation (contrôle et expiration à développer), vérification d'e-mail (confirme l'adresse mais pas la relation d'emploi), ou création par un administrateur (contrôle fort mais charge opérationnelle). Choix à consigner par le binôme.

## 4. Sécurité

| Problème | Identifiant / gravité | Fichier et lignes | Reproduction | Correction proposée |
|---|---|---|---|---|
| La suite actuelle teste les modèles et quelques fonctions de middleware, mais pas les routes Flight ni les formulaires HTML. Les parcours et erreurs HTTP n'ont donc pas de preuve automatisée dans le dépôt. | **AUD-03 — majeur** | [tests/run.php](../tests/run.php#L1), [public/index.php](../public/index.php#L51) | Lancer `php tests/run.php` : les assertions portent sur SQLite/modèles et fonctions de sécurité ; aucune requête HTTP n'est faite. Le serveur intégré n'a pas pu écouter pendant cet audit. | Ajouter des tests d'intégration HTTP ou une checklist de recette manuelle par rôle avec URL, action et résultat observé. Ne déclarer un parcours testé qu'après observation navigateur. |
| Les options de cookie de session et expirations ne sont pas définies dans l'application. | **AUD-02 — majeur** | [public/index.php](../public/index.php#L10) | Constater `session_start()` sans configuration ; attributs effectifs à contrôler dans un navigateur et selon php.ini. Non testés ici. | Configurer `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS avant le démarrage, expiration inactive/absolue et invalidation complète au logout. Adapter `Secure` pour le HTTP local seulement. Source : [OWASP Session Management](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html). |
| Limitation des tentatives gardée dans la session cliente, réinitialisable en changeant de cookie. | **AUD-08 — majeur** | [AuthController.php](../app/controllers/AuthController.php#L30) | Après la limite, démarrer une nouvelle session/cookie et réessayer. Non testé sur HTTP. | Limiter côté serveur par compte et/ou IP, avec temporisation progressive et surveillance sans verrouillage permanent exploitable en déni de service. Source : [OWASP Authentication](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html). |
| Comparaison des rôles non stricte. | **AUD-09 — mineur** | [securite.php](../app/middlewares/securite.php#L56) | Appeler le middleware avec une valeur de rôle inattendue dans un test contrôlé. Non testé via route HTTP. | Ajouter le troisième argument `true` à `in_array()` et valider le rôle contre l'ensemble autorisé. |
| Aucune clé d'idempotence côté serveur. La désactivation visuelle du bouton n'empêche pas deux requêtes déjà parties ou un POST manuel. | **AUD-05 — majeur pour commandes** | [app.js](../public/app.js#L98), [CommandeController.php](../app/controllers/CommandeController.php#L65), [Commande.php](../app/models/Commande.php#L185) | Envoyer deux fois le même POST de commande : chaque soumission valide peut créer une commande et diminuer le stock. Non soumis pendant l'audit. | Clé d'opération unique enregistrée/consommée côté serveur ou contrainte d'idempotence ; conserver Post/Redirect/Get et le retour d'attente comme aides UI. |
| Annulation : le statut est lu avant transaction ; le stock est rétabli puis une mise à jour non conditionnelle est exécutée. La transition n'est donc pas atomique explicitement ; une répétition/concurrence peut produire une erreur ou une remise en stock incorrecte selon l'entrelacement et le traitement du moteur. | **AUD-01 — majeur** | [Commande.php](../app/models/Commande.php#L245), L251–271 | Soumettre deux annulations quasi simultanées ou rejouer la mise à jour dans un scénario concurrent ; comparer statut/stock. Non testé en concurrence. | Dans une transaction, changer d'abord le statut avec `WHERE statut='en_cours'`, continuer uniquement si une ligne a changé, puis restituer le stock et valider. Ajouter un scénario de transition répétée/concurrente. |
| Contrôles positifs : mots de passe hachés, erreurs de connexion génériques, requêtes préparées et CSRF serveur. | **Contrôle positif** | [AuthController.php](../app/controllers/AuthController.php#L40), [Utilisateur.php](../app/models/Utilisateur.php#L23), [securite.php](../app/middlewares/securite.php#L5) | Tests SQLite réussis ; les tests couvrent le rejet du jeton CSRF invalide. | Maintenir les contrôles sur chaque POST et les compléter par des tests de routes. Sources : [OWASP Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html), [OWASP CSRF](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html). |

La validation serveur existe dans les contrôleurs de formulaire ; les champs HTML ne sont qu'un complément. En-têtes de sécurité, configuration HTTPS et réponses HTTP réelles ne sont pas audités sur serveur.

## 5. Ergonomie de chaque formulaire

### Constats transversaux

Les formulaires inspectés utilisent majoritairement des libellés visibles, des types de champs adaptés, une colonne logique, des erreurs textuelles et un réaffichage de la saisie pour clients, produits et commandes. Le JavaScript ajoute une validation au flou et désactive certains boutons à la soumission ; ce comportement n'a pas été testé sans JavaScript, au clavier ou avec lecteur d'écran.

Le CSS donne une hauteur de 44 px aux champs/boutons standards et 36 px aux petits boutons ([style.css](../public/style.css#L336)). WCAG 2.2 AA prévoit une cible minimale de 24 × 24 CSS px avec exceptions : les dimensions déclarées dépassent ce repère, mais cela ne démontre pas le contraste ou l'accessibilité globale ([W3C Target Size](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum)). Le breakpoint à 900 px est présent ([style.css](../public/style.css#L323)), sans test mobile réel. Les ratios de contraste n'ont pas été calculés ; le repère WCAG AA est 4,5:1 pour le texte courant et 3:1 pour le grand texte ([W3C Contrast](https://www.w3.org/WAI/WCAG20/Understanding/contrast-minimum.html)). Les PDF de formulaires du dépôt servent de grille qualitative, pas de norme chiffrée.

| Formulaire | Constat et problème | Identifiant / gravité | Reproduction et correction proposée |
|---|---|---|---|
| Inscription | Nom, e-mail et mot de passe avec aide. La confirmation du mot de passe a été retirée volontairement selon le choix ergonomique du binôme ; ce n'est pas un défaut. Le bouton œil permet d'afficher/masquer la saisie ([champ_mot_de_passe.php](../app/views/partials/champ_mot_de_passe.php), interaction dans [app.js](../public/app.js#L56)). | **Choix confirmé par la personne responsable** | Vérifier en recette clavier que le bouton œil est accessible, annonce bien son état et ne perd pas le focus. Ne pas réintroduire le champ de confirmation. |
| Connexion | E-mail + mot de passe, erreur générique, bouton attente, e-mail conservé par contrôleur. | À vérifier | Essayer clavier, gestionnaire de mots de passe, retour après erreur et affichage du mot de passe ; non observé dans un navigateur. |
| Client | Identité puis coordonnées ; requis/facultatif, erreurs proches du champ, saisie réaffichée ([form.php](../app/views/clients/form.php#L24), [controller](../app/controllers/ClientController.php#L73)). | À vérifier | Vérifier focus sur première erreur, association programmatique erreur/champ (`aria-describedby`, `aria-invalid`) et petits écrans. La présence de messages ne suffit pas à valider leur annonce. |
| Produit | Nom, catégorie, prix Ar, stock ; erreurs et saisie réaffichées ([form.php](../app/views/produits/form.php#L14)). | À vérifier | Même recette focus/lecteur d'écran/mobile ; vérifier que les erreurs de catégorie et nombres sont annoncées. |
| Commande | Client puis lignes produit/quantité ; anciennes valeurs rendues après erreur ([form.php](../app/views/commandes/form.php#L31)). | À vérifier | Ajouter une ligne au clavier, produire une erreur de stock, observer conservation/focus et lecteurs d'écran. L'ajout dynamique ne gère pas explicitement le focus/annonce. |
| Profil | Blocs séparés informations/mot de passe, ancien mot de passe requis, rôle en lecture seule ([profil/index.php](../app/views/profil/index.php#L18)). | **AUD-11 — mineur** | Modifier l'e-mail et vérifier qu'aucune validation de propriété n'est déclenchée ([ProfilController.php](../app/controllers/ProfilController.php#L17)). Si utilisé pour récupération, vérifier l'adresse avant prise d'effet. |
| Administration des rôles | Sélecteur avec rôle actuel, formulaire protégé CSRF ([comptes.php](../app/views/administration/comptes.php)). | À vérifier | Tester clavier et confirmation avant promotion/rétrogradation. La vue n'affiche pas de confirmation dédiée. |

Le double-envoi doit être traité côté serveur (AUD-05), pas seulement par l'état du bouton. Une recette devra couvrir clavier, focus visible, erreurs, texte agrandi, mobile et contraste mesuré. Le choix de retirer la confirmation du mot de passe et d'ajouter un bouton œil vient du binôme ; ces éléments ne sont pas comptés comme défauts.

## 6. Données : stock, commandes et suppressions

Le schéma [database/schema.sql](../database/schema.sql) suit les entités françaises de `docs/modele.md`, contraint rôles/statuts, prix/stock non négatifs, quantité positive et clés étrangères avec `ON DELETE RESTRICT`. Clients et produits utilisent `supprime_le`; listes les masquent, commandes conservent lignes et prix du moment. Les tests passent pour création transactionnelle, refus de stock insuffisant, annulation et historique après suppression.

| Problème | Identifiant / gravité | Fichier/lignes | Reproduction | Correction proposée |
|---|---|---|---|---|
| La transition d'annulation n'est pas explicitement atomique ; sous concurrence ou répétition, elle peut échouer ou appliquer un effet de stock incorrect selon l'entrelacement. | **AUD-01 — majeur** | [Commande.php](../app/models/Commande.php#L245) | Double POST concurrent d'annulation, comparer stock avant/après ; non testé ici. | Transition conditionnelle dans transaction, puis crédit stock une seule fois ; test concurrent/répété. |
| Pas de corbeille/restauration ni journal des opérations. | **AUD-12 — mineur / niveau 3** | [Client.php](../app/models/Client.php#L96), [Produit.php](../app/models/Produit.php#L148) | Supprimer un élément ; aucune route de restauration repérée dans [routes.php](../app/config/routes.php). | Acceptable au socle ; si niveau 3 retenu, définir restauration, rétention et journal d'audit. |
| Contrôles positifs : créations vérifient client/produits actifs, stock décrémenté dans transaction, prix de vente copié, historiques conservés. | **Contrôle positif** | [Commande.php](../app/models/Commande.php#L185), [Client.php](../app/models/Client.php#L96) | Tests en mémoire SQLite réussis. | Conserver et compléter par scénario concurrent et recette par rôle. |

## 7. Écarts avec le cahier des charges

Le cahier des charges est présent dans le dépôt (`docs/pdf/Cahier_des_charges_application.pdf`), il n'a pas été demandé à l'utilisateur.

| Niveau | État constaté | Écarts |
|---|---|---|
| **1 — socle** | Inscription, connexion, rôles, clients (liste, détail, formulaire, suppression) présents ; modèles testés. | Récupération de mot de passe pas réalisée ; parcours et droits à valider en HTTP. |
| **2 — complet** | Produits, commandes, recherche/tri/filtres, tableau de bord et profil présents. | Double annulation/double soumission à corriger ; pas de recette visuelle multi-rôle. |
| **3 — avancé** | Suppression logique et historique de commande existants. | E-mail de récupération, corbeille/restauration et journal d'actions absents. `AuditLog` est une option dans le cahier. |
| Livrables/démonstration | README, scripts SQL, dix PNG desktop, notes de recherche et tests présents. | Démonstration attendue (inscription, client, commande, filtre, action interdite, suppression confirmée, tableau de bord), relecture croisée et recette navigateur non réalisées dans cet audit. |

## 8. Plan d'action

Estimations indicatives en heures à confirmer ; aucun responsable n'est assigné sans décision du binôme.

| Ordre | Tâche | Référence | Effort estimé | Responsable |
|---:|---|---|---:|---|
| 1 | Rendre le changement de statut atomique et tester annulation répétée/concurrente. | AUD-01 | 1–2 h | À décider |
| 2 | Configurer cookies, HTTPS, expiration et fin de session. | AUD-02 | 1–2 h | À décider |
| 3 | Recetter navigateur : quatre rôles, routes interdites, IDs d'autres utilisateurs, erreurs, 404, formulaires et responsive ; noter les résultats. | AUD-03 | 2–3 h | À décider |
| 4 | Ajouter idempotence serveur aux commandes et mutations sensibles. | AUD-05 | 2–4 h | À décider |
| 5 | Gérer la confidentialité et la rotation du code d'entreprise ; sécuriser les comptes démo avant exposition hors poste local. | AUD-04, AUD-07 | 1–3 h | À décider |
| 6 | Tester contraste, clavier, focus, associations d'erreurs, zoom, largeur mobile et bouton œil. | AUD-11 | 2–4 h | À décider |
| 7 | Implémenter récupération par e-mail si requise, avec tests jeton expiré/usage unique. | AUD-06 | 4–8 h + configuration | À décider |
| 8 | Décider si corbeille et journal d'audit sont dans le niveau 3 demandé. | AUD-12 | 2–6 h selon décision | À décider |
| 9 | Faire la démonstration, la relecture croisée et compléter journal/bilan. | Cahier des charges | 1–2 h | À décider |

## Références

### Documents du dépôt

- `docs/pdf/Cahier_des_charges_application.pdf` — rôles, niveaux, livrables et démonstration.
- `docs/pdf/Besoins_fondamentaux_application.pdf` — éléments attendus et pièges des dix besoins.
- `docs/pdf/formulaire/` — supports pédagogiques sur structure, libellés, validation et ergonomie.
- `docs/modele.md`, `docs/maquettes.md`, `docs/recherche-celina.md`, `docs/recherche/Tiavina.md`.

### Sources fiables

- OWASP, [Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html) ; [Session Management](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html).
- OWASP, [CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html) ; [Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html).
- W3C WAI, [Labels des formulaires](https://www.w3.org/WAI/tutorials/forms/labels/), [WCAG 2.2 taille des cibles](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum), [contraste minimum](https://www.w3.org/WAI/WCAG20/Understanding/contrast-minimum.html).

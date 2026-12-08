# Recherche — tâches de Tiavina

## Authentification

Le mot de passe ne doit jamais être conservé en clair : PHP `password_hash()` produit un hachage adapté aux mots de passe et `password_verify()` le vérifie. Une session convient ici à une application web rendue côté serveur : le navigateur garde un identifiant de session, tandis que les informations d'identité restent côté serveur. Après connexion, l'identifiant de session est renouvelé. Une réinitialisation par e-mail est prévue au cahier des charges, mais reste hors du socle actuel faute de service d'envoi configuré.

Sources : [PHP — password_hash](https://www.php.net/manual/fr/function.password-hash.php), [PHP — Sessions](https://www.php.net/manual/fr/book.session.php), [OWASP — Password Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html).

## Autorisation

L'authentification établit l'identité ; l'autorisation décide si cette identité peut effectuer une action. Les contrôles doivent être faits sur le serveur pour chaque route, même si le menu masque les liens interdits. L'inscription publique attribue toujours le rôle `utilisateur`; les routes protégées rechargent le compte et son rôle depuis SQLite à chaque requête. Les routes de détail contrôlent aussi le rôle autorisé pour éviter un accès par simple modification d'identifiant.

Sources : [OWASP — Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html), [FlightPHP — Routing](https://docs.flightphp.com/).

## Navigation et erreurs

Une route associe une méthode HTTP et un chemin à une action. Une page doit avoir une adresse directe, et une route inconnue doit répondre avec le statut HTTP 404 et une explication compréhensible. Les pages réservées contrôlent aussi l'identité et le rôle côté serveur ; masquer un lien dans le menu ne protège pas une URL saisie directement.

Sources : [FlightPHP — Routing](https://docs.flightphp.com/), [MDN — 404 Not Found](https://developer.mozilla.org/fr/docs/Web/HTTP/Status/404).

## Tableau de bord et profil

Un tableau de bord doit répondre rapidement aux questions de gestion avec quelques indicateurs métier, une période et une définition claire. Celui-ci propose les clients actifs, produits actifs, stock bas, commandes en cours, commandes à préparer aujourd'hui et le chiffre d'affaires des commandes payées créées dans la période sélectionnée. Les commandes d'un utilisateur sont limitées aux siennes ; le gestionnaire voit les totaux globaux. Le tableau de bord est sur `/tableau-de-bord`, tandis que `/` sert de catalogue public. Le profil permet de corriger son nom et son e-mail ; un changement de mot de passe exige la vérification de l'ancien. Le rôle n'est jamais modifiable dans le profil.

Source : [Nielsen Norman Group — Dashboard Design](https://www.nngroup.com/articles/dashboard-design/).

## Design : persona, navigation, grille et charte

Le persona est un outil de conception synthétique fondé sur des recherches d'utilisateurs, pas une personne réelle ni une intuition présentée comme un fait. Le menu suit les tâches principales et garde des liens cohérents selon les droits. Une grille et une échelle d'espacement rendent les pages répétables ; couleurs, typographie, boutons, formulaires et états sont documentés ensemble pour former une charte simple. Les valeurs visuelles définitives restent à valider par les deux membres à partir des maquettes.

Sources : [Nielsen Norman Group — Personas](https://www.nngroup.com/articles/persona/), [Material Design — Layout](https://m3.material.io/foundations/layout/overview), [GOV.UK Design System](https://design-system.service.gov.uk/).

## Limites et décisions ouvertes

- Aucun fournisseur d'envoi n'est configuré : le parcours de réinitialisation indique cette limite et ne prétend pas envoyer un e-mail.
- La création de compte publique ne peut pas attribuer les rôles gestionnaire ou administrateur; ces rôles sont attribués depuis l'espace administrateur.
- Les dix maquettes PNG desktop sont présentes et reliées aux routes dans `docs/maquettes.md`; la comparaison visuelle dans le navigateur et la validation finale des contrastes restent à faire en binôme.

# Recherche — tâches de Tiavina

## Authentification

Le mot de passe ne doit jamais être conservé en clair : PHP `password_hash()` produit un hachage adapté aux mots de passe et `password_verify()` le vérifie. Une session convient ici à une application web rendue côté serveur : le navigateur garde un identifiant de session, tandis que les informations d'identité restent côté serveur. Après connexion, l'identifiant de session est renouvelé. Une réinitialisation par e-mail est prévue au cahier des charges, mais reste hors du socle actuel faute de service d'envoi configuré.

Sources : [PHP — password_hash](https://www.php.net/manual/fr/function.password-hash.php), [PHP — Sessions](https://www.php.net/manual/fr/book.session.php), [OWASP — Password Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html).

## Autorisation

L'authentification établit l'identité ; l'autorisation décide si cette identité peut effectuer une action. Les contrôles doivent être faits sur le serveur pour chaque route, même si le menu masque les liens interdits. Le rôle est chargé depuis la session créée par le serveur après lecture du compte en base ; l'inscription publique attribue toujours le rôle `utilisateur`. Le contrôle de propriété des ressources sera à appliquer lors de l'ajout des routes de détail et de commande.

Sources : [OWASP — Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html), [FlightPHP — Routing](https://docs.flightphp.com/).

## Navigation et erreurs

Une route associe une méthode HTTP et un chemin à une action. Une page doit avoir une adresse directe, et une route inconnue doit répondre avec le statut HTTP 404 et une explication compréhensible. Les pages réservées contrôlent aussi l'identité et le rôle côté serveur ; masquer un lien dans le menu ne protège pas une URL saisie directement.

Sources : [FlightPHP — Routing](https://docs.flightphp.com/), [MDN — 404 Not Found](https://developer.mozilla.org/fr/docs/Web/HTTP/Status/404).

## Tableau de bord et profil

Un tableau de bord doit répondre rapidement aux questions de gestion avec quelques indicateurs métier, une période et une définition claire. Le premier tableau de bord propose ici des nombres simples : clients actifs, produits actifs et commandes en cours ; il est visible aux gestionnaires. Le profil permet de corriger son nom et son e-mail ; un changement de mot de passe exige la vérification de l'ancien. Le rôle n'est jamais modifiable dans le profil.

Source : [Nielsen Norman Group — Dashboard Design](https://www.nngroup.com/articles/dashboard-design/).

## Design : persona, navigation, grille et charte

Le persona est un outil de conception synthétique fondé sur des recherches d'utilisateurs, pas une personne réelle ni une intuition présentée comme un fait. Le menu suit les tâches principales et garde des liens cohérents selon les droits. Une grille et une échelle d'espacement rendent les pages répétables ; couleurs, typographie, boutons, formulaires et états sont documentés ensemble pour former une charte simple. Les valeurs visuelles définitives restent à valider par les deux membres à partir des maquettes.

Sources : [Nielsen Norman Group — Personas](https://www.nngroup.com/articles/persona/), [Material Design — Layout](https://m3.material.io/foundations/layout/overview), [GOV.UK Design System](https://design-system.service.gov.uk/).

## Limites et décisions ouvertes

- Aucun e-mail de vérification ou de réinitialisation n'est envoyé ; aucun fournisseur n'est configuré.
- La création de compte publique ne peut pas attribuer les rôles gestionnaire ou administrateur.
- Les maquettes doivent être dessinées/validées par le binôme ; le prompt fourni est à envoyer à Claude avec le cahier des charges.
- Les contrastes et tailles de cibles seront vérifiés sur les PNG avant de figer les choix graphiques.

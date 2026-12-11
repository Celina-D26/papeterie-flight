# Recherche — niveau 3 (sécurité des comptes, traçabilité, usage réel)

Note rédigée par ETU 2. Chaque point indique ce qui a été retenu pour le projet.

## 1. Mot de passe oublié et jetons

- Le jeton est généré avec une source aléatoire sûre (`random_bytes`), jamais avec `rand()`.
- Il est stocké **haché** (SHA-256) : une fuite de la base ne donne pas de jeton utilisable.
- Il est à **usage unique** et expire vite ; le nombre de demandes et d'essais est limité.
- La réponse est identique que l'adresse existe ou non (pas d'énumération de comptes).
- Retenu : table `reinitialisations_mot_de_passe`, `DEMANDES_MAX = 3`, `ESSAIS_CODE_MAX = 5`, durée configurable.
- Sources :
  - OWASP, Forgot Password Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html
  - OWASP, Authentication Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html
  - PHP, `random_bytes` — https://www.php.net/manual/fr/function.random-bytes.php
  - PHP, `hash` — https://www.php.net/manual/fr/function.hash.php

## 2. Vérification de l'e-mail

- Un lien à jeton prouve que la personne possède l'adresse ; le changement d'adresse reste « en attente » tant qu'il n'est pas confirmé.
- Retenu : colonnes `email_verifie_le` et `email_en_attente`, envoi simulé dans `database/emails.log`.
- Source : OWASP, Authentication Cheat Sheet (section sur la vérification des adresses) — lien ci-dessus.

## 3. Formulaires, CSRF et envois en double

- Un jeton CSRF protège chaque formulaire qui modifie des données.
- Un **jeton à usage unique** par formulaire de création évite les doublons si l'envoi est répété (idée d'idempotence : répéter la requête ne crée pas une deuxième ressource).
- Retenu : `_csrf`, `_jeton_unique`, redirection vers la ressource déjà créée en cas de répétition.
- Sources :
  - OWASP, CSRF Prevention Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
  - IETF, brouillon « Idempotency-Key HTTP Header » — https://datatracker.ietf.org/doc/draft-ietf-httpapi-idempotency-key-header/

## 4. Journal d'audit

- Enregistrer qui, quoi, quand, sans jamais écrire de mot de passe ni de jeton.
- Le journal n'est pas modifiable depuis l'application et n'est lisible que par l'administrateur.
- Retenu : table `journal_audit`, fonction `journaliser()`, filtres et pagination.
- Source : OWASP, Logging Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html

## 5. Corbeille et clés étrangères

- Suppression logique (`supprime_le`) : les commandes qui référencent un client ou un produit restent intactes ; la suppression définitive est refusée s'il existe des commandes.
- Les clés étrangères de SQLite doivent être activées (`PRAGMA foreign_keys = ON`) pour être appliquées.
- Source : SQLite, Foreign Key Support — https://www.sqlite.org/foreignkeys.html

## 6. Perte de connexion

- `navigator.onLine` et l'événement `offline` indiquent seulement l'état du réseau local : ils ne prouvent pas que le serveur répond. On s'appuie donc aussi sur l'échec réel de `fetch`.
- `AbortController` permet d'abandonner un envoi trop long (délai de 15 s).
- Retenu : bandeau `#reseau`, bouton « Réessayer », blocage du double envoi.
- Sources :
  - MDN, `Navigator.onLine` — https://developer.mozilla.org/en-US/docs/Web/API/Navigator/onLine
  - MDN, événement `offline` — https://developer.mozilla.org/en-US/docs/Web/API/Window/offline_event
  - MDN, `AbortController` — https://developer.mozilla.org/en-US/docs/Web/API/AbortController
  - MDN, Using the Fetch API — https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch

## 7. Langue et accessibilité

- La langue choisie est stockée côté serveur (préférence du compte) et l'attribut `lang` de la page suit ce choix.
- Une alerte ne doit pas reposer sur la seule couleur : un texte et un lien l'accompagnent.
- Sources :
  - W3C, Internationalization Q&A — https://www.w3.org/International/questions/qa-i18n
  - W3C, WCAG 2.1, Use of Color — https://www.w3.org/WAI/WCAG21/Understanding/use-of-color.html

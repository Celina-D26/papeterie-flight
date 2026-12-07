# Git — Méthode de travail (SwiftyCar)

## Sommaire

- **[1. Historique](#1-historique)**
- **[2. Le quoi et le pourquoi](#2-le-quoi-et-le-pourquoi)**
- **[3. Où on l'utilise](#3-où-on-lutilise)**
- **[4. Architecture des branches](#4-architecture-des-branches)**
- **[5. Commandes de base](#5-commandes-de-base)**
- **[6. Méthode : une branche par fonctionnalité](#6-méthode--une-branche-par-fonctionnalité)**
- **[7. Éviter les conflits](#7-éviter-les-conflits)**
- **[8. Résoudre un conflit](#8-résoudre-un-conflit)**
- **[9. Ce qu'on ne commit jamais](#9-ce-quon-ne-commit-jamais)**
- **[10. Livraison](#10-livraison)**
- **[11. Dépannage rapide](#11-dépannage-rapide)**

---

## 1. Historique

Git a été créé en 2005 par Linus Torvalds pour gérer le code du noyau Linux. GitHub (2008) est un site qui héberge des dépôts Git et ajoute la collaboration : Pull Requests, revues, invitations.

**[↑ Retour au sommaire](#sommaire)**

---

## 2. Le quoi et le pourquoi

**Quoi** : Git enregistre l'historique du code sous forme de commits. Chaque personne a une copie complète du projet.

**Pourquoi** : travailler à deux sur le même projet sans s'écraser le travail, revenir en arrière en cas d'erreur, savoir qui a changé quoi.

**[↑ Retour au sommaire](#sommaire)**

---

## 3. Où on l'utilise

Couche « gestion du code source » : Git tourne en local (terminal), GitHub sert de dépôt central (`origin`) entre Tiavina et Celina.

**[↑ Retour au sommaire](#sommaire)**

---

## 4. Architecture des branches

```
main      ●──────────────────────────────●   versions livrables (APK final)
           \                            /
develop     ●───●────●─────●───────────●     intégration du travail des deux
                 \  /       \         /
feature/*         ●●         ●───●───●       une branche par fonctionnalité
```

| Branche | Rôle | Règle |
|---|---|---|
| `main` | Version stable, livrable | On n'y écrit jamais directement |
| `develop` | Fusion du travail de chacun | On y fusionne par Pull Request |
| `feature/<nom>` | Une fonctionnalité | Créée depuis `develop`, supprimée après fusion |

Noms des branches de fonctionnalité :

```text
feature/liste-voitures
feature/fiche-voiture
feature/reservation
feature/notification
```

**[↑ Retour au sommaire](#sommaire)**

---

## 5. Commandes de base

Dans le dossier du projet (`~/WEB/MOBILE/SwiftyCar`) :

```bash
# Récupérer le projet (une seule fois, côté Celina)
git clone git@github.com:UTILISATEUR/SwiftyCar.git

# Voir l'état : fichiers modifiés, branche courante
git status

# Changer de branche
git switch develop

# Créer une branche et s'y placer
git switch -c feature/liste-voitures

# Préparer les fichiers pour le commit
git add .
git add src/views/VoituresPage.vue

# Enregistrer (commit) avec un message court
git commit -m "Liste : affichage des voitures"

# Envoyer sur GitHub (première fois sur une branche)
git push -u origin feature/liste-voitures

# Envoyer ensuite
git push

# Récupérer les changements de GitHub
git pull

# Historique résumé
git log --oneline -10

# Voir ce qui a changé avant de commit
git diff
```

**[↑ Retour au sommaire](#sommaire)**

---

## 6. Méthode : une branche par fonctionnalité

À répéter pour **chaque** fonctionnalité :

```bash
# 1. Partir d'un develop à jour
git switch develop
git pull

# 2. Créer sa branche
git switch -c feature/liste-voitures

# 3. Coder, puis enregistrer souvent (petits commits)
git add .
git commit -m "Liste : lecture de la collection cars"

# 4. Récupérer le travail de l'autre avant de finir
git pull origin develop

# 5. Envoyer sa branche
git push -u origin feature/liste-voitures
```

Ensuite, sur GitHub :
1. Ouvrir une **Pull Request** : *base* `develop`, *compare* `feature/liste-voitures`.
2. L'autre personne regarde rapidement, puis clique **Merge**.
3. Cliquer **Delete branch**.

Puis, chacun en local :

```bash
git switch develop
git pull
git branch -d feature/liste-voitures
```

Messages de commit : une phrase courte, par exemple `Fiche : affichage du prix`, `Connexion : erreurs dans un toast`.

**[↑ Retour au sommaire](#sommaire)**

---

## 7. Éviter les conflits

Un conflit arrive quand deux personnes modifient **les mêmes lignes**. Règles :

1. **Chacun ses fichiers.** Tiavina : `VoituresPage.vue`, `VoitureDetailPage.vue`. Celina : `services/reservations.ts`, `services/notifications.ts`, `MesLocationsPage.vue`.
2. **Fichiers partagés** : `src/router/index.ts`, `package.json`, `package-lock.json`. Ne les modifier que pour ajouter des lignes.
3. **Dans `router/index.ts`**, chacun écrit ses routes dans son propre bloc :

```typescript
const routes: Array<RouteRecordRaw> = [
  // --- Tiavina ---
  { path: '/', redirect: '/login' },
  { path: '/login', name: 'Login', component: LoginPage },

  // --- Celina ---
  // (ses routes ici)
]
```

4. **Ne pas changer le contrat** (champs de `cars` et `rentals`, noms des fonctions des services) sans prévenir l'autre.
5. **`git pull origin develop` souvent**, au moins avant d'ouvrir la Pull Request.
6. **Ne jamais reformater un fichier entier** (indentation, ordre des imports) : ça crée des conflits inutiles.

**[↑ Retour au sommaire](#sommaire)**

---

## 8. Résoudre un conflit

Git marque le fichier ainsi :

```text
<<<<<<< HEAD
{ path: '/mes-locations', component: MesLocationsPage },
=======
{ path: '/voiture/:id', component: VoitureDetailPage },
>>>>>>> origin/develop
```

Pour régler :
1. Ouvrir le fichier, garder **les deux** lignes si elles sont toutes deux utiles.
2. Supprimer les trois lignes `<<<<<<<`, `=======`, `>>>>>>>`.
3. Terminer :

```bash
git add src/router/index.ts
git commit -m "Fusion : routes de Celina et de Tiavina"
git push
```

Conflit dans `package-lock.json` : reprendre celui de `develop`, puis laisser npm le mettre à jour :

```bash
git checkout origin/develop -- package-lock.json
npm install
git add package-lock.json
git commit -m "Fusion : package-lock"
```

**[↑ Retour au sommaire](#sommaire)**

---

## 9. Ce qu'on ne commit jamais

- `.env` (configuration Firebase) : chacun a le sien, copié depuis `.env.example`.
- `node_modules/`, `dist/`, `android/app/build/`.
- Le chemin local de Gradle de Tiavina : `android/gradle/wrapper/gradle-wrapper.properties` est marqué `skip-worktree` sur son poste.

Vérifier avant chaque commit :

```bash
git status
```

**[↑ Retour au sommaire](#sommaire)**

---

## 10. Livraison

Quand `develop` contient tout et fonctionne :

1. Pull Request `develop` → `main` sur GitHub, puis **Merge**.
2. Tiavina compile l'APK depuis `main` :

```bash
git switch main
git pull
java21
npm run build
npx cap sync
cd android
./gradlew assembleDebug
```

3. L'APK se trouve dans `android/app/build/outputs/apk/debug/app-debug.apk`.

**[↑ Retour au sommaire](#sommaire)**

---

## 11. Dépannage rapide

| Problème | Solution |
|---|---|
| `git push` refusé (rejected) | `git pull`, puis `git push` |
| J'ai codé sur la mauvaise branche | `git stash`, `git switch` vers la bonne branche, `git stash pop` |
| Annuler les changements d'un fichier | `git restore chemin/fichier` |
| Changer de branche avec des fichiers non enregistrés | `git stash`, puis `git switch`, puis `git stash pop` |
| Je ne sais plus où j'en suis | `git status` puis `git log --oneline -5` |

**[↑ Retour au sommaire](#sommaire)**
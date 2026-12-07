# Prompt Claude — maquettes desktop Papeterie

Tu es un designer UX/UI senior. À partir des deux documents joints (`docs/pdf/Cahier_des_charges_application.pdf` et `docs/pdf/Besoins_fondamentaux_application.pdf`) et du contexte ci-dessous, dessine les écrans d'une application de gestion de papeterie en français.

## Livrables impératifs

Produis **un fichier PNG distinct par page**, en version desktop seulement. Chaque image doit montrer une page complète dans un viewport de **1440 × 1000 px**, nette, sans assemblage de plusieurs pages, sans appareil en perspective, sans annotations hors interface et sans filigrane. N'invente pas de page mobile. N'incorpore pas les écrans en planche-contact. Nomme les fichiers exactement : `01-connexion.png`, `02-inscription.png`, `03-tableau-de-bord.png`, `04-clients-liste.png`, `05-client-detail.png`, `06-client-formulaire.png`, `07-produits-liste.png`, `08-commandes-liste.png`, `09-profil.png`, `10-404.png`.

Si tu ne peux pas générer plusieurs fichiers pendant une réponse, commence par `01-connexion.png`, puis génère les autres pages dans des réponses successives en gardant strictement le même système visuel. Ne remplace jamais plusieurs livrables par une seule image.

## Contexte et rôles

Petite papeterie à Antananarivo. Utilisateurs : employé qui saisit des commandes, gestionnaire qui pilote clients/produits/commandes, administrateur qui gère les comptes et droits. Les visiteurs peuvent s'inscrire et se connecter. Interface de travail en français, claire, chaleureuse, sobre et crédible pour une petite entreprise. Prix en ariary (Ar). Utilise des données fictives plausibles, sans données personnelles réelles.

## Direction artistique

Construis un design system cohérent : fond ivoire clair, encre bleu nuit, accent vert profond et accent secondaire terracotta discret, typographie sans-serif très lisible, grille desktop régulière, espacements cohérents, tableaux aérés, bordures fines, boutons et champs cohérents. Garde un contraste texte/fond fort. Ne dépends jamais uniquement de la couleur pour communiquer un statut : ajoute libellés et icônes simples. La navigation doit avoir un état actif visible. Crée des composants réutilisables pour en-tête, navigation latérale ou supérieure, fil d'Ariane, boutons, champs, badges, tableaux, alertes, état vide et pagination. Pas de graphisme décoratif qui réduit la place disponible.

## Contenu de chaque écran

1. **Connexion** : logo typographique Papeterie, e-mail, mot de passe, bouton principal, lien inscription, lien mot de passe oublié présenté comme indisponible/à venir.
2. **Inscription** : nom, e-mail, mot de passe, confirmation du mot de passe, aide sur les exigences, bouton créer un compte, lien connexion. Ne propose aucun choix de rôle.
3. **Tableau de bord gestionnaire** : navigation active Tableau de bord, période, indicateurs clients actifs / produits actifs / commandes en cours, graphique lisible des commandes par période, liste courte des commandes récentes, raccourcis utiles.
4. **Liste clients** : titre et bouton nouveau client, recherche, filtres et tri visibles, tableau (nom, e-mail, téléphone, dernière activité), pagination, exemple de message d'état vide en composant discret.
5. **Détail client** : identité et coordonnées, actions modifier/supprimer, commandes liées avec statut et date, retour à la liste.
6. **Formulaire client** : création/édition, nom obligatoire, téléphone/e-mail/adresse facultatifs, erreurs de validation près des champs, enregistrer/annuler, confirmation avant suppression représentée par une boîte de dialogue.
7. **Liste produits** : recherche, filtre catégorie et stock, tri, tableau (produit, catégorie, prix Ar, stock), alertes de stock bas, pagination.
8. **Liste commandes** : recherche, filtres période/statut/client, tableau (référence, client, date, lignes, total Ar, statut), action détail, pagination.
9. **Profil** : nom et e-mail, rôle affiché en lecture seule, zone séparée de changement du mot de passe avec mot de passe actuel et nouveau, messages d'aide et sauvegarde.
10. **404** : message humain « Page introuvable », explication brève, bouton retour à l'accueil, même identité visuelle.

## Cohérence fonctionnelle et qualité

Montre les retours de succès/erreur de façon non ambiguë et une hiérarchie claire. Les écrans de listes doivent montrer le tri et la pagination sans surcharger la page. Les actions dangereuses sont visuellement distinctes et demandent confirmation. N'affiche pas d'action de gestion des comptes aux autres rôles. Utilise les mêmes noms, formats de date, monnaie, marges, couleurs et composants sur les dix PNG. Avant de livrer, vérifie orthographe française, alignements, absence de texte coupé, lisibilité à taille normale et respect d'un écran desktop 1440 × 1000.

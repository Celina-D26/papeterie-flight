# Charte visuelle — Papeterie

## Identité

- **Nom affiché :** Papeterie
- **Symbole :** feuille stylisée dans un carré vert, utilisée avec le nom du service.
- **Ton :** français simple et direct ; les confirmations expliquent l'effet de l'action et les erreurs indiquent comment corriger le formulaire.

## Couleurs

| Usage | Couleur |
|---|---|
| Fond ivoire | `#faf6ec` |
| Surface des cartes | `#fffdf8` |
| Texte principal bleu nuit | `#14213d` |
| Texte secondaire | `#555e6e` |
| Vert principal et liens | `#1f5e4a` |
| Danger / terre cuite | `#8f3a22` sur `#f7e4df` |
| Attention / ambre | `#8a5a00` sur `#fbf0cf` |
| Focus clavier | `#e0a100` |

Rapports de contraste calculés à partir des couleurs du CSS : texte principal/fond `14,80:1`, texte secondaire/fond `6,06:1`, vert/fond `7,05:1`, danger/fond d'alerte `6,12:1`, ambre/fond d'alerte `5,21:1`. Ces valeurs concernent ces paires précises, pas toutes les combinaisons d'écran.

## Typographie et composants

- Police système sans empattement (`system-ui`, puis polices système de secours).
- Titres bleu nuit, texte courant à contraste élevé, aides en texte secondaire.
- Cartes claires avec bordure ivoire, coins arrondis de 8 à 12 px.
- Bouton principal vert, bouton secondaire clair bordé, action destructive terre cuite.
- Étiquettes de statut associent toujours couleur et texte/symbole.
- Focus clavier visible avec contour ambre.
- Les champs et boutons courants ont une hauteur minimale de 44 px ; la feuille CSS réorganise les grilles sous 900 px.

Les maquettes desktop sont répertoriées dans [maquettes.md](maquettes.md). La comparaison visuelle aux maquettes et l'essai mobile sont clôturés administrativement à la demande de Tiavina ; aucune navigation navigateur n'a été réalisée dans ce lot.

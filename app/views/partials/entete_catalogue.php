<<<<<<< HEAD
$cheminCatalogue = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
=======
<?php 
$cheminCatalogue = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
?>
>>>>>>> origin/feature/Frontend
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · Papeterie</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="zone">
    <header class="barre catalogue-barre">
        <a class="logo" href="/"><span class="logo-icone"></span>Papeterie</a>
        <nav class="actions" aria-label="Navigation principale">
            <a href="/produits"<?= in_array($cheminCatalogue, ['/', '/produits'], true) ? ' aria-current="page"' : '' ?>>Catalogue</a>
            <?php if (!empty($_SESSION['utilisateur'])): ?>
                <?php if (($_SESSION['utilisateur']['role'] ?? '') === 'administrateur'): ?>
                    <a class="bouton bouton-clair bouton-petit" href="/administration/comptes">Administration</a>
                <?php else: ?>
                    <a class="bouton bouton-clair bouton-petit" href="/tableau-de-bord">Tableau de bord</a>
                <?php endif; ?>
                <form method="post" action="/deconnexion">
                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                    <button type="submit" class="bouton bouton-petit bouton-clair">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/connexion">Connexion</a>
                <a class="bouton bouton-petit" href="/inscription">Créer un compte</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="contenu contenu-catalogue">

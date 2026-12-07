<?php
// En-tête commun des pages connectées : <head>, menu latéral et barre du haut.
// Variables attendues : $titre (obligatoire) et $fil (fil d'Ariane, facultatif).

$role = role_connecte();
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$nomUtilisateur = $_SESSION['utilisateur']['nom'];
$initiales = mb_strtoupper(mb_substr($nomUtilisateur, 0, 1));
if (strpos($nomUtilisateur, ' ') !== false) {
    $initiales .= mb_strtoupper(mb_substr(substr($nomUtilisateur, strpos($nomUtilisateur, ' ') + 1), 0, 1));
}

// Liste des liens du menu selon le rôle : [adresse, texte].
$liens = [];
if ($role === 'gestionnaire' || $role === 'utilisateur') {
    $liens[] = ['/', 'Tableau de bord'];
    $liens[] = ['/clients', 'Clients'];
    $liens[] = ['/produits', 'Produits'];
    $liens[] = ['/commandes', 'Commandes'];
}
if ($role === 'gestionnaire') {
    $liens[] = ['/categories', 'Catégories'];
}
if ($role === 'administrateur') {
    $liens[] = ['/administration/comptes', 'Comptes'];
}
$liens[] = ['/profil', 'Profil'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · Papeterie</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="appli">
    <aside class="menu">
        <a class="logo" href="/"><span class="logo-icone"></span>Papeterie</a>
        <nav aria-label="Navigation principale">
            <?php foreach ($liens as $lien): ?>
                <?php
                // Le lien est actif si on est sur sa page (ou une page qui en dépend).
                $actif = ($lien[0] === '/') ? ($chemin === '/') : (strpos($chemin, $lien[0]) === 0);
                ?>
                <a href="<?= $lien[0] ?>" class="<?= $actif ? 'actif' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?>><?= e($lien[1]) ?></a>
            <?php endforeach; ?>
        </nav>
        <p class="menu-role">Rôle : <?= e(ucfirst($role)) ?></p>
    </aside>

    <div class="zone">
        <header class="barre">
            <span>Papeterie Antananarivo</span>
            <div class="barre-utilisateur">
                <span><?= e($nomUtilisateur) ?></span>
                <span class="avatar"><?= e($initiales) ?></span>
                <form method="post" action="/deconnexion">
                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                    <button type="submit" class="bouton bouton-petit bouton-clair">Déconnexion</button>
                </form>
            </div>
        </header>

        <main class="contenu">
            <?php if (!empty($fil)): ?>
                <nav class="fil" aria-label="Fil d’Ariane">
                    <?php foreach ($fil as $i => $element): ?>
                        <?php if ($i > 0): ?> › <?php endif; ?>
                        <?php if ($element[1] !== null): ?>
                            <a href="<?= $element[1] ?>"><?= e($element[0]) ?></a>
                        <?php else: ?>
                            <strong><?= e($element[0]) ?></strong>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

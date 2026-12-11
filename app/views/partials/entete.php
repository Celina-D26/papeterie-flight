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
    $liens[] = ['/tableau-de-bord', 'menu.tableau_de_bord'];
    $liens[] = ['/clients', 'menu.clients'];
    $liens[] = ['/produits', 'menu.produits'];
    $liens[] = ['/commandes', 'menu.commandes'];
}
if ($role === 'gestionnaire') {
    $liens[] = ['/categories', 'menu.categories'];
    $liens[] = ['/corbeille', 'menu.corbeille'];
}
if ($role === 'administrateur') {
    $liens[] = ['/administration/comptes', 'menu.comptes'];
    $liens[] = ['/corbeille', 'menu.corbeille'];
    $liens[] = ['/admin/journal', 'menu.journal'];
}

// Icônes du menu (SVG en ligne, style trait) : une par adresse.
$icones = [
    '/tableau-de-bord' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    '/clients' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    '/produits' => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/>',
    '/commandes' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/>',
    '/categories' => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
    '/corbeille' => '<path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>',
    '/admin/journal' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/>',
    '/administration/comptes' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
];
?>
<!DOCTYPE html>
<html lang="<?= e(langue_courante()) ?>">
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
        <nav aria-label="<?= e(t('menu.navigation')) ?>">
            <?php foreach ($liens as $lien): ?>
                <?php
                // Le lien est actif si on est sur sa page (ou une page qui en dépend).
                $actif = strpos($chemin, $lien[0]) === 0;
                ?>
                <a href="<?= $lien[0] ?>" class="<?= $actif ? 'actif' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?>>
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><?= $icones[$lien[0]] ?? '' ?></svg>
                    <span><?= e(t($lien[1])) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="menu-bas">
            <?php $profilActif = strpos($chemin, '/profil') === 0; ?>
            <a href="/profil" class="menu-profil<?= $profilActif ? ' actif' : '' ?>" title="<?= e(t('menu.mon_profil')) ?>"<?= $profilActif ? ' aria-current="page"' : '' ?>>
                <span class="avatar"><?= e($initiales) ?></span>
                <span class="menu-profil-texte">
                    <strong><?= e($nomUtilisateur) ?></strong>
                    <small><?= e(t('role.' . $role)) ?></small>
                </span>
            </a>
            <form method="post" action="/deconnexion">
                <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                <button type="submit" class="menu-deconnexion">
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    <span><?= e(t('menu.deconnexion')) ?></span>
                </button>
            </form>
        </div>
    </aside>

    <div class="zone">
        <main class="contenu">
            <div id="reseau" class="reseau" role="alert" aria-live="assertive" hidden
                 data-hors-ligne="<?= e(t('reseau.hors_ligne')) ?>" data-echec="<?= e(t('reseau.echec')) ?>"
                 data-lent="<?= e(t('reseau.lent')) ?>" data-retour="<?= e(t('reseau.retour')) ?>"
                 data-envoi="<?= e(t('reseau.envoi')) ?>">
                <span data-texte></span>
                <button type="button" class="bouton bouton-petit" data-reessayer hidden><?= e(t('reseau.reessayer')) ?></button>
            </div>
            <?php if (!email_verifie() && strpos($chemin, '/verification-email') !== 0): ?>
                <p class="alerte alerte-info" role="status">
                    ! <?= e(t('bandeau.email_non_verifie')) ?>
                    <a href="/verification-email"><strong><?= e(t('bandeau.verifier')) ?></strong></a>
                </p>
            <?php endif; ?>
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

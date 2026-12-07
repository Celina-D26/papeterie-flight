<?php
// Pagination : "Affichage 1–6 sur 128" et les boutons de pages.
// Variables : $page, $pages, $total, $parPage, $filtres (tableau des critères à garder dans l'URL).

$premier = ($total == 0) ? 0 : ($page - 1) * $parPage + 1;
$dernier = min($page * $parPage, $total);
$adresse = function ($numero) use ($filtres) {
    return '?' . http_build_query(array_merge($filtres, ['page' => $numero]));
};
?>
<div class="pagination">
    <span class="discret">Affichage <?= $premier ?>–<?= $dernier ?> sur <?= $total ?></span>
    <?php if ($pages > 1): ?>
        <nav class="pages" aria-label="Pagination">
            <?php if ($page > 1): ?>
                <a href="<?= e($adresse($page - 1)) ?>">‹ Précédent</a>
            <?php endif; ?>
            <?php for ($n = max(1, $page - 2); $n <= min($pages, $page + 2); $n++): ?>
                <?php if ($n == $page): ?>
                    <span class="page-courante" aria-current="page"><?= $n ?></span>
                <?php else: ?>
                    <a href="<?= e($adresse($n)) ?>"><?= $n ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
                <a href="<?= e($adresse($page + 1)) ?>">Suivant ›</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>

<?php
$fil = [['Accueil', '/'], ['Produits', null]];
$estPublic = empty($_SESSION['utilisateur']);
if ($estPublic) {
    require __DIR__ . '/../partials/entete_catalogue.php';
} else {
    require __DIR__ . '/../partials/entete.php';
}
$estGestionnaire = (role_connecte() === 'gestionnaire');
$filtres = ['q' => $q, 'categorie' => $categorie, 'stock' => $stock, 'tri' => $tri, 'sens' => $sens];
?>

<div class="entete-page">
    <div>
        <h1>Produits</h1>
        <p class="discret"><?= (int) $nombreActifs ?> produits actifs · <?= (int) $stockBas ?> en stock bas.</p>
    </div>
    <?php if ($estGestionnaire): ?>
        <div class="actions">
            <a class="bouton bouton-clair" href="/categories">Catégories</a>
            <a class="bouton" href="/produits/nouveau">+ Nouveau produit</a>
        </div>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<?php if ($stockBas > 0): ?>
    <p class="alerte alerte-erreur" role="status">
        ! <?= (int) $stockBas ?> produit(s) ont un stock inférieur à <?= Produit::STOCK_BAS ?> unités.
        <a href="/produits?stock=bas"><strong>Afficher le stock bas</strong></a>
    </p>
<?php endif; ?>

<form class="filtres" method="get" action="/produits">
    <label for="q" class="cache">Rechercher</label>
    <input type="search" id="q" name="q" data-recherche-auto value="<?= e($q) ?>" placeholder="Rechercher un produit…">

    <label for="categorie" class="cache">Catégorie</label>
    <select id="categorie" name="categorie">
        <option value="0">Catégorie : Toutes</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= $categorie == $cat['id'] ? 'selected' : '' ?>>Catégorie : <?= e($cat['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="stock" class="cache">Stock</label>
    <select id="stock" name="stock">
        <option value="">Stock : Tous</option>
        <option value="bas" <?= $stock == 'bas' ? 'selected' : '' ?>>Stock bas</option>
        <option value="disponible" <?= $stock == 'disponible' ? 'selected' : '' ?>>Stock suffisant</option>
    </select>

    <span class="espace"></span>
    <label for="tri">Trier par</label>
    <select id="tri" name="tri">
        <option value="nom" <?= $tri == 'nom' ? 'selected' : '' ?>>Nom</option>
        <option value="categorie" <?= $tri == 'categorie' ? 'selected' : '' ?>>Catégorie</option>
        <option value="prix" <?= $tri == 'prix' ? 'selected' : '' ?>>Prix</option>
        <option value="stock" <?= $tri == 'stock' ? 'selected' : '' ?>>Stock</option>
    </select>
    <label for="sens" class="cache">Ordre</label>
    <select id="sens" name="sens">
        <option value="ASC" <?= $sens == 'ASC' ? 'selected' : '' ?>>Croissant ↑</option>
        <option value="DESC" <?= $sens == 'DESC' ? 'selected' : '' ?>>Décroissant ↓</option>
    </select>
    <button type="submit" class="bouton bouton-clair">Rechercher</button>
</form>

<?php if (!$produits): ?>
    <p class="vide"><strong>Aucun produit trouvé.</strong> Modifiez la recherche ou les filtres.</p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th class="droite">Prix unitaire</th>
                    <th class="droite">Stock</th>
                    <?php if ($estGestionnaire): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td>
                            <a href="/produits/<?= (int) $produit['id'] ?>" title="Voir la fiche de <?= e($produit['nom']) ?>">
                                <strong><?= e($produit['nom']) ?></strong>
                            </a>
                        </td>
                        <td><?= e($produit['categorie']) ?></td>
                        <td class="droite"><?= prix($produit['prix']) ?></td>
                        <td class="droite"><?= (int) $produit['stock'] ?> <?= badge_stock($produit['stock']) ?></td>
                        <?php if ($estGestionnaire): ?>
                            <td>
                                <div class="actions">
                                    <a href="/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
                                    <form method="post" action="/produits/<?= (int) $produit['id'] ?>/supprimer"
                                          data-confirmer="Retirer ce produit du catalogue ? Les anciennes commandes le garderont.">
                                        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                                        <button type="submit" class="lien-danger">Retirer</button>
                                    </form>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>

<?php if ($estPublic): ?>
    <?php require __DIR__ . '/../partials/pied_catalogue.php'; ?>
<?php else: ?>
    <?php require __DIR__ . '/../partials/pied.php'; ?>
<?php endif; ?>

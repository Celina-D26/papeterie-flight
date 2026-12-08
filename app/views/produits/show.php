<?php
$fil = [['Accueil', '/'], ['Produits', '/produits'], [$produit['nom'], null]];
$estPublic = empty($_SESSION['utilisateur']);
if ($estPublic) {
    require __DIR__ . '/../partials/entete_catalogue.php';
} else {
    require __DIR__ . '/../partials/entete.php';
}
$estGestionnaire = (role_connecte() === 'gestionnaire');
?>

<div class="entete-page">
    <div>
        <a href="/produits" class="lien-retour">‹ Retour à la liste</a>
        <h1><?= e($produit['nom']) ?></h1>
        <p class="discret">Catégorie : <?= e($produit['categorie']) ?></p>
    </div>
    <div class="actions">
        <?php if ($estGestionnaire): ?>
            <a class="bouton bouton-clair" href="/produits/<?= (int) $produit['id'] ?>/modifier">✎ Modifier</a>
        <?php endif; ?>
        <?php if ($produit['stock'] > 0): ?>
            <?php if (role_connecte() === 'administrateur'): ?>
                <span class="discret">La commande est réservée aux comptes employés.</span>
            <?php else: ?>
                <a class="bouton" href="/commandes/nouvelle?produit=<?= (int) $produit['id'] ?>"><?= $estPublic ? 'Se connecter pour commander' : '+ Commander ce produit' ?></a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<?php if ($produit['stock'] < Produit::STOCK_BAS): ?>
    <p class="alerte alerte-erreur" role="status">
        ! <?= $produit['stock'] > 0 ? 'Stock bas : il reste ' . (int) $produit['stock'] . ' unité(s).' : 'Rupture de stock : ce produit ne peut pas être commandé pour le moment.' ?>
    </p>
<?php endif; ?>

<section class="carte carte-formulaire">
    <h2>Informations</h2>
    <dl class="coordonnees">
        <dt>Catégorie</dt>
        <dd><?= e($produit['categorie']) ?></dd>
        <dt>Prix unitaire</dt>
        <dd><?= prix($produit['prix']) ?></dd>
        <dt>Stock disponible</dt>
        <dd><?= (int) $produit['stock'] ?> unité(s) <?= badge_stock($produit['stock']) ?></dd>
    </dl>

    <?php if ($estGestionnaire): ?>
        <form method="post" action="/produits/<?= (int) $produit['id'] ?>/supprimer" class="espace-haut"
              data-confirmer="Retirer ce produit du catalogue ? Les anciennes commandes le garderont.">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <button type="submit" class="bouton bouton-danger-clair bouton-petit">Retirer du catalogue</button>
        </form>
    <?php endif; ?>
</section>

<?php if ($estPublic): ?>
    <?php require __DIR__ . '/../partials/pied_catalogue.php'; ?>
<?php else: ?>
    <?php require __DIR__ . '/../partials/pied.php'; ?>
<?php endif; ?>

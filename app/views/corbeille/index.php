<?php
$fil = [['Accueil', '/'], ['Corbeille', null]];
require __DIR__ . '/../partials/entete.php';
$estAdmin = role_connecte() === 'administrateur';
$total = count($clients) + count($produits);

// Une section de la corbeille (clients ou produits) : $type, $titre, $elements, $lien (colonne "liens")
function ligne_corbeille($type, $element, $nombreLie, $texteLie, $estAdmin)
{
    ob_start(); ?>
    <div class="actions actions-fin">
        <form method="post" action="/corbeille/<?= e($type) ?>/<?= (int) $element['id'] ?>/restaurer">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <button type="submit" class="bouton bouton-petit">Restaurer</button>
        </form>
        <?php if ($estAdmin): ?>
            <?php if ($nombreLie > 0): ?>
                <span class="discret" title="<?= e($texteLie) ?>">Suppression impossible</span>
            <?php else: ?>
                <form method="post" action="/corbeille/<?= e($type) ?>/<?= (int) $element['id'] ?>/supprimer"
                      data-confirmer="Supprimer « <?= e($element['nom']) ?> » pour toujours ? Cette action est irréversible.">
                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                    <button type="submit" class="bouton bouton-petit bouton-danger-clair">Supprimer définitivement</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php return ob_get_clean();
}
?>

<div class="entete-page">
    <div>
        <h1>Corbeille</h1>
        <p class="discret"><?= (int) $total ?> élément(s) supprimé(s). Restaurer remet l’élément tel qu’il était ; ses commandes n’ont jamais été touchées.</p>
    </div>
</div>

<?php if ($succes): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
<?php endif; ?>
<?php if ($erreur): ?>
    <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreur) ?></p>
<?php endif; ?>
<?php if (!$estAdmin): ?>
    <p class="alerte alerte-info">La suppression définitive est réservée à l’administrateur.</p>
<?php endif; ?>

<h2>Clients supprimés (<?= count($clients) ?>)</h2>
<?php if (!$clients): ?>
    <p class="vide">Aucun client dans la corbeille.</p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead><tr><th>Nom</th><th>E-mail</th><th>Supprimé le</th><th class="droite">Commandes</th><th class="droite">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><strong><?= e($client['nom']) ?></strong></td>
                        <td><?= e($client['email'] ?: '—') ?></td>
                        <td><?= date_fr($client['supprime_le']) ?></td>
                        <td class="droite"><?= (int) $client['nombre_commandes'] ?></td>
                        <td><?= ligne_corbeille('clients', $client, (int) $client['nombre_commandes'], 'Des commandes sont rattachées à ce client : on le garde pour l’historique.', $estAdmin) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<h2 class="espace-haut">Produits supprimés (<?= count($produits) ?>)</h2>
<?php if (!$produits): ?>
    <p class="vide">Aucun produit dans la corbeille.</p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead><tr><th>Nom</th><th>Catégorie</th><th>Supprimé le</th><th class="droite">Prix</th><th class="droite">Stock</th><th class="droite">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><strong><?= e($produit['nom']) ?></strong></td>
                        <td><?= e($produit['categorie'] ?: '—') ?></td>
                        <td><?= date_fr($produit['supprime_le']) ?></td>
                        <td class="droite"><?= prix($produit['prix']) ?></td>
                        <td class="droite"><?= (int) $produit['stock'] ?></td>
                        <td><?= ligne_corbeille('produits', $produit, (int) $produit['nombre_lignes'], 'Ce produit figure dans des commandes : on le garde pour l’historique.', $estAdmin) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

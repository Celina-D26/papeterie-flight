<?php
$fil = [['Accueil', '/'], ['Produits', '/produits'], ['Catégories', null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <h1>Catégories</h1>
        <p class="discret">Les familles de produits de la papeterie.</p>
    </div>
</div>

<?php if ($erreur): ?>
    <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreur) ?></p>
<?php endif; ?>
<?php if ($succes): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
<?php endif; ?>

<section class="carte">
    <h2>Ajouter une catégorie</h2>
    <form method="post" action="/categories" class="filtres">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
        <label for="nouvelle" class="cache">Nom de la catégorie</label>
        <input type="text" id="nouvelle" name="nom" maxlength="100" placeholder="Nom de la catégorie" required>
        <button type="submit" class="bouton">Ajouter la catégorie</button>
    </form>
</section>

<section class="carte espace-haut">
    <h2>Catégories existantes</h2>
    <?php if (!$categories): ?>
        <p class="vide">Aucune catégorie pour le moment.</p>
    <?php else: ?>
        <div class="tableau">
            <table>
                <thead><tr><th>Nom</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <form method="post" action="/categories/<?= (int) $cat['id'] ?>/nom" class="actions">
                                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                                    <label for="cat-<?= (int) $cat['id'] ?>" class="cache">Nom de la catégorie</label>
                                    <input type="text" id="cat-<?= (int) $cat['id'] ?>" name="nom" value="<?= e($cat['nom']) ?>" maxlength="100" required>
                                    <button type="submit" class="bouton bouton-petit bouton-clair">Renommer la catégorie</button>
                                </form>
                            </td>
                            <td>
                                <form method="post" action="/categories/<?= (int) $cat['id'] ?>/supprimer"
                                      data-confirmer="Supprimer cette catégorie ? Elle doit être vide.">
                                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                                    <button type="submit" class="lien-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/pied.php'; ?>

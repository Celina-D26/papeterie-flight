<?php
$modification = isset($produit['id']);
$fil = [['Accueil', '/'], ['Produits', '/produits'], [$modification ? 'Modifier' : 'Nouveau', null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <h1><?= e($titre) ?></h1>
        <p class="discret">Renseignez le produit, son prix en ariary et son stock. Les champs marqués d’un * sont obligatoires.</p>
    </div>
</div>

<section class="carte carte-formulaire">
    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">
            ✕ Le produit n’a pas été enregistré. Corrigez les <?= count($erreurs) ?> champ(s) signalé(s).
        </p>
    <?php endif; ?>

    <form method="post" action="<?= $modification ? '/produits/' . (int) $produit['id'] . '/modifier' : '/produits' ?>">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">

        <div class="champ <?= isset($erreurs['nom']) ? 'champ-erreur' : '' ?>">
            <label for="nom">Nom du produit *</label>
            <input type="text" id="nom" name="nom" value="<?= e($produit['nom'] ?? '') ?>" maxlength="200" autocomplete="off" placeholder="Ex. Cahier A4 96 pages" required autofocus>
            <?php if (isset($erreurs['nom'])): ?><p class="erreur">✕ <?= e($erreurs['nom']) ?></p><?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['categorie_id']) ? 'champ-erreur' : '' ?>">
            <label for="categorie_id">Catégorie *</label>
            <select id="categorie_id" name="categorie_id" required>
                <option value="">Choisir une catégorie</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ($produit['categorie_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>><?= e($cat['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs['categorie_id'])): ?><p class="erreur">✕ <?= e($erreurs['categorie_id']) ?></p><?php endif; ?>
        </div>

        <div class="champ champ-court <?= isset($erreurs['prix']) ? 'champ-erreur' : '' ?>">
            <label for="prix">Prix unitaire (Ar) *</label>
            <input type="number" id="prix" name="prix" value="<?= e($produit['prix'] ?? '') ?>" min="0" step="1" inputmode="numeric" placeholder="3500" required>
            <?php if (isset($erreurs['prix'])): ?><p class="erreur">✕ <?= e($erreurs['prix']) ?></p><?php endif; ?>
        </div>

        <div class="champ champ-court <?= isset($erreurs['stock']) ? 'champ-erreur' : '' ?>">
            <label for="stock">Quantité en stock *</label>
            <input type="number" id="stock" name="stock" value="<?= e($produit['stock'] ?? '') ?>" min="0" step="1" inputmode="numeric" placeholder="50" required>
            <p class="aide">Moins de <?= Produit::STOCK_BAS ?> unités : le produit est signalé « Stock bas ».</p>
            <?php if (isset($erreurs['stock'])): ?><p class="erreur">✕ <?= e($erreurs['stock']) ?></p><?php endif; ?>
        </div>

        <div class="actions actions-ecart">
            <a class="lien-retour" href="/produits">‹ Retour sans enregistrer</a>
            <button type="submit" class="bouton" data-attente="Enregistrement…"><?= $modification ? 'Enregistrer le produit' : 'Ajouter ce produit' ?></button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../partials/pied.php'; ?>

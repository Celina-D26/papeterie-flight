<?php
$fil = [['Accueil', '/'], ['Commandes', '/commandes'], ['Nouvelle', null]];
require __DIR__ . '/../partials/entete.php';

// Anciennes valeurs (si le formulaire est réaffiché après une erreur).
$anciensProduits = $ancien['produit_id'] ?? [];
$anciennesQuantites = $ancien['quantite'] ?? [];
$nombreLignes = max(3, count($anciensProduits));
?>

<div class="entete-page">
    <div>
        <h1>Nouvelle commande</h1>
        <p class="discret">Choisissez un client puis ajoutez les articles vendus. Le champ marqué d’un * est obligatoire.</p>
    </div>
</div>

<?php if (!$clients): ?>
    <p class="vide">
        <strong>Aucun client disponible.</strong>
        <a href="/clients/nouveau">Ajoutez d’abord un client</a>.
    </p>
<?php elseif (!$produits): ?>
    <p class="vide"><strong>Aucun produit en stock.</strong> Il faut un produit disponible pour saisir une commande.</p>
<?php else: ?>
    <section class="carte carte-formulaire">
        <?php if ($erreur): ?>
            <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreur) ?></p>
        <?php endif; ?>

        <form method="post" data-reseau action="/commandes">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <input type="hidden" name="_jeton_unique" value="<?= e($jetonUnique) ?>">

            <fieldset>
            <legend>Client</legend>
            <div class="champ">
                <label for="client_id">Client de la commande *</label>
                <select id="client_id" name="client_id" required>
                    <option value="">Choisir un client</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= (int) $client['id'] ?>" <?= ($ancien['client_id'] ?? 0) == $client['id'] ? 'selected' : '' ?>><?= e($client['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            </fieldset>

            <fieldset>
            <legend>Articles</legend>
            <div id="lignes-commande">
                <?php for ($i = 0; $i < $nombreLignes; $i++): ?>
                    <div class="ligne-commande">
                        <div class="champ">
                            <label for="produit-<?= $i ?>">Produit</label>
                            <select id="produit-<?= $i ?>" name="produit_id[]">
                                <option value="">— Aucun —</option>
                                <?php foreach ($produits as $produit): ?>
                                    <option value="<?= (int) $produit['id'] ?>" <?= ($anciensProduits[$i] ?? 0) == $produit['id'] ? 'selected' : '' ?>>
                                        <?= e($produit['nom']) ?> · <?= prix($produit['prix']) ?> · stock <?= (int) $produit['stock'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="champ">
                            <label for="quantite-<?= $i ?>">Quantité</label>
                            <input type="number" id="quantite-<?= $i ?>" name="quantite[]" min="1" inputmode="numeric" placeholder="1" value="<?= e($anciennesQuantites[$i] ?? '') ?>">
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <button type="button" class="bouton bouton-clair bouton-petit" id="ajouter-ligne">+ Ajouter un article</button>
            <p class="aide">Les lignes laissées vides sont ignorées. Le prix de chaque produit est enregistré au moment de la vente et le stock est mis à jour automatiquement.</p>
            </fieldset>

            <div class="actions actions-ecart">
                <a class="lien-retour" href="/commandes">‹ Retour sans enregistrer</a>
                <button type="submit" class="bouton" data-attente="Enregistrement…">Enregistrer la commande</button>
            </div>
        </form>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

<?php
$modification = isset($client['id']);
$fil = [['Accueil', '/'], ['Clients', '/clients']];
if ($modification) {
    $fil[] = [$client['nom'] ?? 'Client', '/clients/' . (int) $client['id']];
    $fil[] = ['Modifier', null];
} else {
    $fil[] = ['Nouveau', null];
}
require __DIR__ . '/../partials/entete.php';

// Pour la boîte de suppression (gestionnaire, fiche existante seulement).
$peutSupprimer = $modification && role_connecte() === 'gestionnaire';
$nombreCommandes = 0;
?>

<div class="entete-page">
    <div>
        <h1><?= e($titre) ?></h1>
        <p class="discret">Les champs marqués * sont obligatoires.</p>
    </div>
</div>

<section class="carte carte-formulaire">
    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">
            ✕ Le client n’a pas été enregistré. Corrigez les <?= count($erreurs) ?> champ(s) signalé(s).
        </p>
    <?php endif; ?>

    <form method="post" action="<?= $modification ? '/clients/' . (int) $client['id'] . '/modifier' : '/clients' ?>">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">

        <div class="champ <?= isset($erreurs['nom']) ? 'champ-erreur' : '' ?>">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= e($client['nom'] ?? '') ?>" maxlength="120" required>
            <?php if (isset($erreurs['nom'])): ?><p class="erreur">✕ <?= e($erreurs['nom']) ?></p><?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($client['email'] ?? '') ?>" maxlength="254">
            <?php if (isset($erreurs['email'])): ?><p class="erreur">✕ <?= e($erreurs['email']) ?></p><?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['telephone']) ? 'champ-erreur' : '' ?>">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($client['telephone'] ?? '') ?>" maxlength="40">
            <?php if (isset($erreurs['telephone'])): ?><p class="erreur">✕ <?= e($erreurs['telephone']) ?></p><?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['adresse']) ? 'champ-erreur' : '' ?>">
            <label for="adresse">Adresse</label>
            <textarea id="adresse" name="adresse" rows="3" maxlength="500"><?= e($client['adresse'] ?? '') ?></textarea>
            <?php if (isset($erreurs['adresse'])): ?><p class="erreur">✕ <?= e($erreurs['adresse']) ?></p><?php endif; ?>
        </div>

        <div class="actions actions-ecart">
            <div class="actions">
                <button type="submit" class="bouton">Enregistrer</button>
                <a class="bouton bouton-clair" href="<?= $modification ? '/clients/' . (int) $client['id'] : '/clients' ?>">Annuler</a>
            </div>
            <?php if ($peutSupprimer): ?>
                <button type="button" class="bouton bouton-danger-clair" data-ouvre="dialogue-suppression">Supprimer le client</button>
            <?php endif; ?>
        </div>
    </form>
</section>

<?php
if ($peutSupprimer) {
    require __DIR__ . '/../partials/dialogue_suppression_client.php';
}
require __DIR__ . '/../partials/pied.php';
?>

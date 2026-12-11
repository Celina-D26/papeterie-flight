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
        <p class="discret">Les champs marqués d’un * sont obligatoires.</p>
    </div>
</div>

<section class="carte carte-formulaire">
    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>
            ✕ Le client n’a pas été enregistré. Corrigez les <?= count($erreurs) ?> champ(s) signalé(s).
        </p>
    <?php endif; ?>

    <form method="post" data-reseau action="<?= $modification ? '/clients/' . (int) $client['id'] . '/modifier' : '/clients' ?>">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
        <?php if (!empty($jetonUnique)): ?><input type="hidden" name="_jeton_unique" value="<?= e($jetonUnique) ?>"><?php endif; ?>

        <fieldset>
            <legend>Identité</legend>
            <div class="champ <?= isset($erreurs['nom']) ? 'champ-erreur' : '' ?>">
                <label for="nom">Nom du client *</label>
                <input type="text" id="nom" name="nom" value="<?= e($client['nom'] ?? '') ?>"
                       maxlength="120" autocomplete="off" placeholder="Ex. Librairie Soa" required autofocus
                       <?= isset($erreurs['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>>
                <?php if (isset($erreurs['nom'])): ?><p class="erreur" id="erreur-nom">✕ <?= e($erreurs['nom']) ?></p><?php endif; ?>
            </div>
        </fieldset>

        <fieldset>
            <legend>Coordonnées</legend>
            <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
                <label for="email">Adresse e-mail <span class="facultatif">(facultatif)</span></label>
                <input type="email" id="email" name="email" value="<?= e($client['email'] ?? '') ?>"
                       maxlength="254" autocomplete="off" placeholder="contact@exemple.mg"
                       <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?>>
                <?php if (isset($erreurs['email'])): ?><p class="erreur" id="erreur-email">✕ <?= e($erreurs['email']) ?></p><?php endif; ?>
            </div>

            <div class="champ champ-court <?= isset($erreurs['telephone']) ? 'champ-erreur' : '' ?>">
                <label for="telephone">Téléphone <span class="facultatif">(facultatif)</span></label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($client['telephone'] ?? '') ?>"
                       maxlength="40" autocomplete="off" placeholder="034 12 345 67"
                       <?= isset($erreurs['telephone']) ? 'aria-invalid="true" aria-describedby="aide-telephone erreur-telephone"' : '' ?>>
                <p class="aide" id="aide-telephone">Pour joindre le client au sujet d’une commande.</p>
                <?php if (isset($erreurs['telephone'])): ?><p class="erreur" id="erreur-telephone">✕ <?= e($erreurs['telephone']) ?></p><?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['adresse']) ? 'champ-erreur' : '' ?>">
                <label for="adresse">Adresse <span class="facultatif">(facultatif)</span></label>
                <textarea id="adresse" name="adresse" rows="3" maxlength="500" autocomplete="off"
                          placeholder="Rue, quartier, ville" <?= isset($erreurs['adresse']) ? 'aria-invalid="true" aria-describedby="erreur-adresse"' : '' ?>><?= e($client['adresse'] ?? '') ?></textarea>
                <?php if (isset($erreurs['adresse'])): ?><p class="erreur" id="erreur-adresse">✕ <?= e($erreurs['adresse']) ?></p><?php endif; ?>
            </div>
        </fieldset>

        <div class="actions actions-ecart">
            <div class="actions">
                <a class="lien-retour" href="<?= $modification ? '/clients/' . (int) $client['id'] : '/clients' ?>">‹ Retour sans enregistrer</a>
                <?php if ($peutSupprimer): ?>
                    <button type="button" class="bouton bouton-danger-clair bouton-petit" data-ouvre="dialogue-suppression">Supprimer le client</button>
                <?php endif; ?>
            </div>
            <button type="submit" class="bouton" data-attente="Enregistrement…"><?= $modification ? 'Enregistrer les modifications' : 'Ajouter ce client' ?></button>
        </div>
    </form>
</section>

<?php
if ($peutSupprimer) {
    require __DIR__ . '/../partials/dialogue_suppression_client.php';
}
require __DIR__ . '/../partials/pied.php';
?>

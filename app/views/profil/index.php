<?php
$fil = [['Accueil', '/'], ['Profil', null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <h1><?= e(t('profil.titre')) ?></h1>
        <p class="discret"><?= e(t('profil.sous_titre')) ?></p>
    </div>
</div>

<div class="colonne-profil">
    <?php if ($succes): ?>
        <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
    <?php endif; ?>

    <section class="carte">
        <h2><?= e(t('profil.infos')) ?></h2>
        <?php if (isset($erreurs['infos'])): ?>
            <p class="alerte alerte-erreur" id="erreur-infos" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreurs['infos']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="nom"><?= e(t('profil.nom')) ?></label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="200" required <?= isset($erreurs['infos']) ? 'aria-invalid="true" aria-describedby="erreur-infos"' : '' ?>>
            </div>
            <div class="champ">
                <label for="email"><?= e(t('profil.email')) ?></label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required <?= isset($erreurs['infos']) ? 'aria-invalid="true" aria-describedby="erreur-infos"' : '' ?>>
            </div>
            <p class="aide">Si tu changes l’adresse, un lien est envoyé à la nouvelle : l’ancienne reste utilisée jusqu’à la confirmation.</p>
            <div class="champ">
                <label for="role"><?= e(t('profil.role')) ?></label>
                <input type="text" id="role" value="<?= e(t('role.' . role_connecte())) ?>" readonly>
                <p class="aide"><?= e(t('profil.role_aide')) ?></p>
            </div>
            <button type="submit" class="bouton" data-attente="…"><?= e(t('profil.enregistrer')) ?></button>
        </form>
    </section>

    <section class="carte espace-haut">
        <h2>Adresse e-mail</h2>
        <?php $u = $_SESSION['utilisateur']; ?>
        <p>
            <?= e($u['email']) ?> ·
            <?= !empty($u['email_verifie_le']) ? '<span class="badge badge-vert">✓ Vérifiée</span>' : '<span class="badge badge-orange">! Non vérifiée</span>' ?>
        </p>
        <?php if (!empty($u['email_en_attente'])): ?>
            <p class="alerte alerte-info">En attente de confirmation : <strong><?= e($u['email_en_attente']) ?></strong>. Ton adresse actuelle reste utilisée jusqu’au clic sur le lien reçu.</p>
        <?php endif; ?>
        <?php if (empty($u['email_verifie_le']) || !empty($u['email_en_attente'])): ?>
            <div class="actions">
                <form method="post" action="/verification-email/renvoyer">
                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                    <input type="hidden" name="retour" value="/profil">
                    <button type="submit" class="bouton bouton-clair">Renvoyer le lien</button>
                </form>
                <?php if (!empty($u['email_en_attente'])): ?>
                    <form method="post" action="/verification-email/annuler">
                        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                        <button type="submit" class="bouton bouton-danger-clair">Annuler le changement</button>
                    </form>
                <?php endif; ?>
                <a href="/boite-mail">Boîte mail (démo)</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="carte espace-haut">
        <h2><?= e(t('prefs.titre')) ?></h2>
        <p class="discret"><?= e(t('prefs.aide')) ?></p>
        <?php if (isset($erreurs['prefs'])): ?>
            <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreurs['prefs']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil/preferences">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="langue"><?= e(t('prefs.langue')) ?></label>
                <select id="langue" name="langue">
                    <?php foreach (langues_disponibles() as $code => $nomLangue): ?>
                        <option value="<?= e($code) ?>" <?= langue_courante() === $code ? 'selected' : '' ?>><?= e($nomLangue) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="champ">
                <label class="case">
                    <input type="checkbox" name="notifications" value="1" <?= !empty($_SESSION['utilisateur']['notifications']) ? 'checked' : '' ?>>
                    <span><?= e(t('prefs.notifications')) ?></span>
                </label>
            </div>
            <button type="submit" class="bouton" data-attente="…"><?= e(t('prefs.enregistrer')) ?></button>
        </form>
    </section>

    <section class="carte espace-haut">
        <h2><?= e(t('profil.mot_de_passe')) ?></h2>
        <p class="discret"><?= e(t('profil.mot_de_passe_aide')) ?></p>
        <?php if (isset($erreurs['motdepasse'])): ?>
            <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreurs['motdepasse']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil/mot-de-passe">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <?php
            $id = 'ancien';
            $nom = 'ancien_mot_de_passe';
            $libelle = t('profil.mdp_actuel');
            $autocomplete = 'current-password';
            $aide = null;
            $minimum = null;
            require __DIR__ . '/../partials/champ_mot_de_passe.php';

            $id = 'nouveau';
            $nom = 'nouveau_mot_de_passe';
            $libelle = t('profil.mdp_nouveau');
            $autocomplete = 'new-password';
            $minimum = 8;
            require __DIR__ . '/../partials/champ_mot_de_passe.php';
            ?>
            <button type="submit" class="bouton" data-attente="…"><?= e(t('profil.changer_mdp')) ?></button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

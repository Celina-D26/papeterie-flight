<?php
$fil = [['Accueil', '/'], ['Profil', null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <h1>Mon profil</h1>
        <p class="discret">Gérez vos informations et votre mot de passe.</p>
    </div>
</div>

<div class="colonne-profil">
    <?php if ($succes): ?>
        <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
    <?php endif; ?>

    <section class="carte">
        <h2>Informations personnelles</h2>
        <?php if (isset($erreurs['infos'])): ?>
            <p class="alerte alerte-erreur" id="erreur-infos" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreurs['infos']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="200" required <?= isset($erreurs['infos']) ? 'aria-invalid="true" aria-describedby="erreur-infos"' : '' ?>>
            </div>
            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required <?= isset($erreurs['infos']) ? 'aria-invalid="true" aria-describedby="erreur-infos"' : '' ?>>
            </div>
            <p class="aide">Si tu changes l’adresse, un lien est envoyé à la nouvelle : l’ancienne reste utilisée jusqu’à la confirmation.</p>
            <div class="champ">
                <label for="role">Rôle</label>
                <input type="text" id="role" value="<?= e(ucfirst(role_connecte())) ?>" readonly>
                <p class="aide">Le rôle est géré par l’administrateur et ne peut pas être modifié ici.</p>
            </div>
            <button type="submit" class="bouton" data-attente="Enregistrement…">Enregistrer mon profil</button>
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
        <h2>Changer le mot de passe</h2>
        <p class="discret">Utilisez au moins 8 caractères, avec une lettre et un chiffre.</p>
        <?php if (isset($erreurs['motdepasse'])): ?>
            <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreurs['motdepasse']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil/mot-de-passe">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <?php
            $id = 'ancien';
            $nom = 'ancien_mot_de_passe';
            $libelle = 'Mot de passe actuel';
            $autocomplete = 'current-password';
            $aide = null;
            $minimum = null;
            require __DIR__ . '/../partials/champ_mot_de_passe.php';

            $id = 'nouveau';
            $nom = 'nouveau_mot_de_passe';
            $libelle = 'Nouveau mot de passe';
            $autocomplete = 'new-password';
            $minimum = 8;
            require __DIR__ . '/../partials/champ_mot_de_passe.php';
            ?>
            <button type="submit" class="bouton" data-attente="Modification…">Changer mon mot de passe</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

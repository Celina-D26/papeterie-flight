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
            <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreurs['infos']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="200" required>
            </div>
            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="champ">
                <label for="role">Rôle</label>
                <input type="text" id="role" value="<?= e(ucfirst(role_connecte())) ?>" readonly>
                <p class="aide">Le rôle est géré par l’administrateur et ne peut pas être modifié ici.</p>
            </div>
            <button type="submit" class="bouton">Enregistrer le profil</button>
        </form>
    </section>

    <section class="carte espace-haut">
        <h2>Changer le mot de passe</h2>
        <p class="discret">Utilisez au moins 8 caractères, avec une lettre et un chiffre.</p>
        <?php if (isset($erreurs['motdepasse'])): ?>
            <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreurs['motdepasse']) ?></p>
        <?php endif; ?>
        <form method="post" action="/profil/mot-de-passe">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="deux-colonnes">
                <div class="champ">
                    <label for="ancien">Mot de passe actuel</label>
                    <input type="password" id="ancien" name="ancien_mot_de_passe" autocomplete="current-password" required>
                </div>
                <div class="champ">
                    <label for="nouveau">Nouveau mot de passe</label>
                    <input type="password" id="nouveau" name="nouveau_mot_de_passe" minlength="8" autocomplete="new-password" required>
                </div>
            </div>
            <button type="submit" class="bouton bouton-clair">Changer le mot de passe</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

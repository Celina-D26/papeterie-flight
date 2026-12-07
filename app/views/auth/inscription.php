<?php require __DIR__ . '/../partials/entete_simple.php'; ?>

<div class="logo logo-grand"><span class="logo-icone"></span>Papeterie</div>

<section class="carte carte-etroite">
    <h1>Créer un compte</h1>

    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="/inscription">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">

        <div class="champ">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="200" autocomplete="name" required>
        </div>
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
            <p class="aide">Au moins 8 caractères, avec une lettre et un chiffre.</p>
        </div>
        <div class="champ">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required>
        </div>

        <button type="submit" class="bouton bouton-large">Créer mon compte</button>
    </form>

    <p class="pied-carte">Déjà inscrit ? <a href="/connexion"><strong>Se connecter</strong></a></p>
</section>

<?php require __DIR__ . '/../partials/pied_simple.php'; ?>

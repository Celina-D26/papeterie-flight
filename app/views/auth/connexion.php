<?php require __DIR__ . '/../partials/entete_simple.php'; ?>

<div class="logo logo-grand"><span class="logo-icone"></span>Papeterie</div>
<p class="discret">Gérez vos clients, produits et commandes.</p>

<section class="carte carte-etroite">
    <h1>Connexion</h1>

    <?php if ($succes): ?>
        <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="/connexion">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">

        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>
            <p class="aide">
                <a href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
                <strong>Bientôt disponible</strong>
            </p>
        </div>

        <button type="submit" class="bouton bouton-large">Se connecter</button>
    </form>

    <p class="pied-carte">Pas encore de compte ? <a href="/inscription"><strong>Créer un compte</strong></a></p>
</section>

<?php require __DIR__ . '/../partials/pied_simple.php'; ?>

<?php
$fil = [['Accueil', '/'], ['Vérification de l’e-mail', null]];
require __DIR__ . '/../partials/entete.php';
$u = $_SESSION['utilisateur'];
$enAttente = !empty($u['email_en_attente']);
?>

<div class="entete-page">
    <div>
        <h1>Vérification de l’e-mail</h1>
        <p class="discret">Confirme ton adresse pour débloquer toutes les fonctions.</p>
    </div>
</div>

<div class="colonne-profil">
    <?php if ($succes): ?>
        <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreur) ?></p>
    <?php endif; ?>

    <section class="carte">
        <?php if (email_verifie() && !$enAttente): ?>
            <h2>Adresse vérifiée</h2>
            <p>✓ <strong><?= e($u['email']) ?></strong> est vérifiée. Toutes les fonctions sont disponibles.</p>
        <?php else: ?>
            <h2><?= $enAttente ? 'Nouvelle adresse à confirmer' : 'Adresse non vérifiée' ?></h2>
            <?php if ($enAttente): ?>
                <p>Un lien a été envoyé à <strong><?= e($u['email_en_attente']) ?></strong>. Ton adresse actuelle (<strong><?= e($u['email']) ?></strong>) reste utilisée tant que tu n’as pas confirmé.</p>
            <?php else: ?>
                <p>Un lien de vérification a été envoyé à <strong><?= e($u['email']) ?></strong>. Il est valable 24 heures et ne sert qu’une fois.</p>
                <p class="discret">En attendant, tu peux consulter les clients, produits et commandes, mais pas les créer, les modifier ni les supprimer.</p>
            <?php endif; ?>

            <div class="actions">
                <form method="post" action="/verification-email/renvoyer">
                    <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                    <button type="submit" class="bouton" data-attente="Envoi…">Renvoyer le lien</button>
                </form>
                <a class="bouton bouton-clair" href="/boite-mail">Ouvrir la boîte mail (démo)</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

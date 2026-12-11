<?php require __DIR__ . '/../partials/entete_simple.php'; ?>

<div class="logo logo-grand"><span class="logo-icone"></span>Papeterie</div>

<section class="carte carte-etroite">
    <h1>Vérification de l’e-mail</h1>
    <?php if ($ok): ?>
        <p class="alerte alerte-succes" role="status">✓ Ton adresse e-mail est vérifiée. Merci !</p>
        <a class="bouton bouton-large" href="<?= $connecte ? '/tableau-de-bord' : '/connexion' ?>"><?= $connecte ? 'Aller au tableau de bord' : 'Se connecter' ?></a>
    <?php else: ?>
        <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreur) ?></p>
        <a class="bouton bouton-large" href="<?= $connecte ? '/verification-email' : '/connexion' ?>"><?= $connecte ? 'Demander un nouveau lien' : 'Se connecter pour demander un nouveau lien' ?></a>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/pied_simple.php'; ?>

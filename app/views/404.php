<?php require __DIR__ . '/partials/entete_simple.php'; ?>

<div class="logo"><span class="logo-icone"></span>Papeterie</div>
<p class="code-404">404</p>
<h1>Page introuvable</h1>
<p class="discret texte-centre">
    <?= e($message !== '' ? $message : 'Cette page n’existe pas ou a été déplacée.') ?><br>
    Vérifiez l’adresse, ou revenez à l’accueil pour retrouver vos clients, produits et commandes.
</p>
<a class="bouton" href="/">Retour à l’accueil</a>

<?php require __DIR__ . '/partials/pied_simple.php'; ?>

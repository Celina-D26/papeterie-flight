<nav aria-label="Navigation principale">
    <a href="/">Papeterie</a>
    <?php if (!empty($_SESSION['utilisateur'])): ?>
        <a href="/clients">Clients</a>
        <a href="/produits">Produits</a>
        <a href="/commandes">Commandes</a>
        <?php if (in_array($_SESSION['utilisateur']['role'], ['gestionnaire','administrateur'], true)): ?><a href="/">Tableau de bord</a><?php endif; ?>
        <a href="/profil">Mon profil</a>
        <form method="post" action="/deconnexion" style="display:inline">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(jeton_csrf(), ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Déconnexion</button>
        </form>
    <?php else: ?>
        <a href="/connexion">Connexion</a><a href="/inscription">Inscription</a>
    <?php endif; ?>
</nav>

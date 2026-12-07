<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/style.css">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <?php require __DIR__ . '/partials/navigation.php'; ?>
    <main>
        <h1>Papeterie</h1>
        <p>Application de gestion de papeterie.</p>
        <?php if (empty($_SESSION['utilisateur'])): ?>
            <p>Connectez-vous pour accéder à l'application.</p>
        <?php elseif (in_array($_SESSION['utilisateur']['role'], ['gestionnaire', 'administrateur'], true)): ?>
            <h2>Tableau de bord</h2>
            <ul>
                <li>Clients actifs : <?= (int) $stats['clients'] ?></li>
                <li>Produits actifs : <?= (int) $stats['produits'] ?></li>
                <li>Commandes en cours : <?= (int) $stats['commandes'] ?></li>
            </ul>
        <?php else: ?>
            <p>Bonjour <?= htmlspecialchars($_SESSION['utilisateur']['nom'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <?php endif; ?>
    </main>
</body>
</html>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> · Papeterie</title>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <main>
        <p><a href="/">Accueil</a></p>
        <h1>Clients</h1>
        <?php if ($clients === []): ?>
            <p>Aucun client pour le moment.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($clients as $client): ?>
                    <li>
                        <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>
                        <?php if ($client['email'] !== null && $client['email'] !== ''): ?>
                            — <?= htmlspecialchars($client['email'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>

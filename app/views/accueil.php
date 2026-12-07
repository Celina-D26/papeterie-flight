<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/style.css">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <main>
        <h1>Papeterie</h1>
        <p>Application de gestion de papeterie.</p>
        <p><a href="/clients">Consulter les clients</a></p>
        <p><a href="/produits">Consulter les produits</a></p>
        <p><a href="/commandes">Consulter les commandes</a></p>
    </main>
</body>
</html>

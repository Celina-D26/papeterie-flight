<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/style.css">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> · Papeterie</title>
</head>
<body>
    <?php require __DIR__ . '/../partials/navigation.php'; ?>
    <main>
        <h1>Clients</h1>
        <?php if ($message): ?><p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <p><a href="/clients/nouveau">Ajouter un client</a></p>
        <form method="get" action="/clients">
            <label for="q">Rechercher (nom, e-mail, téléphone)</label>
            <input id="q" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
            <label for="sort">Trier par</label>
            <select id="sort" name="sort">
                <?php foreach (['nom' => 'Nom', 'email' => 'E-mail', 'cree_le' => 'Date d’ajout'] as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $sort === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <label for="direction">Ordre</label>
            <select id="direction" name="direction">
                <option value="ASC" <?= $direction === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                <option value="DESC" <?= $direction === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
            </select>
            <button type="submit">Appliquer</button>
        </form>
        <?php if ($clients === []): ?>
            <p>Aucun client trouvé. Tu peux en ajouter un avec le lien ci-dessus.</p>
        <?php else: ?>
            <p><?= (int) $total ?> client(s) · page <?= (int) $page ?> sur <?= (int) $pages ?></p>
            <table>
                <thead><tr><th scope="col">Nom</th><th scope="col">E-mail</th><th scope="col">Téléphone</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($client['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($client['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/clients/<?= (int) $client['id'] ?>">Détail</a> ·
                            <a href="/clients/<?= (int) $client['id'] ?>/modifier">Modifier</a>
                            <?php if (($_SESSION['utilisateur']['role'] ?? '') === 'gestionnaire'): ?>
                                <form method="post" action="/clients/<?= (int) $client['id'] ?>/supprimer" onsubmit="return confirm('Supprimer ce client ?');" style="display:inline">
                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(jeton_csrf(), ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <nav aria-label="Pagination">
                <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>&amp;q=<?= rawurlencode($q) ?>&amp;sort=<?= rawurlencode($sort) ?>&amp;direction=<?= rawurlencode($direction) ?>">Précédent</a><?php endif; ?>
                <?php if ($page < $pages): ?><a href="?page=<?= $page + 1 ?>&amp;q=<?= rawurlencode($q) ?>&amp;sort=<?= rawurlencode($sort) ?>&amp;direction=<?= rawurlencode($direction) ?>">Suivant</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </main>
</body>
</html>

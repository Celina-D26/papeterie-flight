<?php
$fil = [['Accueil', '/'], ['Journal', null]];
require __DIR__ . '/../partials/entete.php';
// $filtres (action, utilisateur, du, au) est aussi gardé dans les liens de pagination.
?>

<div class="entete-page">
    <div>
        <h1>Journal des actions</h1>
        <p class="discret"><?= (int) $total ?> action(s) enregistrée(s). Aucun mot de passe ni jeton n’est conservé ici.</p>
    </div>
</div>

<form class="filtres" method="get" action="/admin/journal">
    <label for="action" class="cache">Action</label>
    <select id="action" name="action">
        <option value="">Action : toutes</option>
        <?php foreach ($actions as $code => $texte): ?>
            <option value="<?= e($code) ?>" <?= $filtres['action'] === $code ? 'selected' : '' ?>><?= e($texte) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="utilisateur" class="cache">Utilisateur</label>
    <select id="utilisateur" name="utilisateur">
        <option value="">Utilisateur : tous</option>
        <option value="aucun" <?= $filtres['utilisateur'] === 'aucun' ? 'selected' : '' ?>>Aucun (visiteur)</option>
        <?php foreach ($comptes as $compte): ?>
            <option value="<?= (int) $compte['id'] ?>" <?= $filtres['utilisateur'] === (string) $compte['id'] ? 'selected' : '' ?>><?= e($compte['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="du">Du</label>
    <input type="date" id="du" name="du" value="<?= e($filtres['du']) ?>" class="champ-date">
    <label for="au">au</label>
    <input type="date" id="au" name="au" value="<?= e($filtres['au']) ?>" class="champ-date">

    <button type="submit" class="bouton bouton-clair">Filtrer</button>
    <?php if (array_filter($filtres)): ?>
        <a href="/admin/journal">Réinitialiser</a>
    <?php endif; ?>
</form>

<?php if (!$lignes): ?>
    <p class="vide"><strong>Aucune action trouvée.</strong> Modifiez les filtres.</p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead>
                <tr><th>Date</th><th>Action</th><th>Utilisateur</th><th>Cible</th><th>Détails</th><th>IP</th></tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($ligne['cree_le']))) ?></td>
                        <td><span class="badge <?= strpos($ligne['action'], 'echoue') !== false || strpos($ligne['action'], 'bloquee') !== false ? 'badge-rouge' : (strpos($ligne['action'], 'supprim') !== false ? 'badge-orange' : 'badge-vert') ?>"><?= e($actions[$ligne['action']] ?? $ligne['action']) ?></span></td>
                        <td><?= $ligne['utilisateur_id'] ? e($ligne['utilisateur_nom']) : '<span class="discret">Visiteur</span>' ?></td>
                        <td><?= $ligne['cible_type'] ? e($ligne['cible_type']) . ($ligne['cible_id'] ? ' #' . (int) $ligne['cible_id'] : '') : '—' ?></td>
                        <td><?= e($ligne['details']) ?></td>
                        <td class="discret"><?= e($ligne['adresse_ip']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

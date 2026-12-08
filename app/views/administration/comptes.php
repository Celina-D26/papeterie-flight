<?php
$fil = [['Accueil', '/'], ['Comptes', null]];
require __DIR__ . '/../partials/entete.php';
$roles = ['utilisateur' => 'Utilisateur', 'gestionnaire' => 'Gestionnaire', 'administrateur' => 'Administrateur'];
?>

<div class="entete-page">
    <div>
        <h1>Comptes utilisateurs</h1>
        <p class="discret">Une inscription publique crée toujours un compte « Utilisateur ». Seul un administrateur peut changer un rôle.</p>
    </div>
</div>

<?php if ($erreur): ?>
    <p class="alerte alerte-erreur" role="alert">✕ <?= e($erreur) ?></p>
<?php endif; ?>
<?php if ($succes): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($succes) ?></p>
<?php endif; ?>

<div class="tableau">
    <table>
        <thead>
            <tr><th>Nom</th><th>E-mail</th><th>Créé le</th><th>Rôle</th></tr>
        </thead>
        <tbody>
            <?php foreach ($comptes as $compte): ?>
                <tr>
                    <td><strong><?= e($compte['nom']) ?></strong></td>
                    <td><?= e($compte['email']) ?></td>
                    <td><?= date_fr($compte['cree_le']) ?></td>
                    <td>
                        <?php if ($compte['id'] == $_SESSION['utilisateur']['id']): ?>
                            <?= e($roles[$compte['role']]) ?> <span class="discret">(vous)</span>
                        <?php else: ?>
                            <form method="post" action="/administration/comptes/<?= (int) $compte['id'] ?>/role" class="actions">
                                <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
                                <label for="role-<?= (int) $compte['id'] ?>" class="cache">Rôle de <?= e($compte['nom']) ?></label>
                                <select id="role-<?= (int) $compte['id'] ?>" name="role">
                                    <?php foreach ($roles as $valeur => $texte): ?>
                                        <option value="<?= $valeur ?>" <?= $compte['role'] == $valeur ? 'selected' : '' ?>><?= $texte ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="bouton bouton-petit bouton-clair">Changer le rôle</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

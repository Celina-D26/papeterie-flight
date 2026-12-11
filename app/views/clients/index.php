<?php
$fil = [['Accueil', '/'], ['Clients', null]];
require __DIR__ . '/../partials/entete.php';

// Critères de la recherche, gardés dans les liens de pagination.
$filtres = ['q' => $q, 'activite' => $activite, 'tri' => $tri, 'sens' => $sens];
?>

<div class="entete-page">
    <div>
        <h1>Clients</h1>
        <p class="discret"><?= (int) $total ?> client(s) trouvé(s).</p>
    </div>
    <a class="bouton" href="/clients/nouveau">+ Nouveau client</a>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<form class="filtres" method="get" action="/clients">
    <label for="q" class="cache">Rechercher</label>
    <input type="search" id="q" name="q" data-recherche-auto value="<?= e($q) ?>" placeholder="Rechercher un nom, un e-mail…">

    <label for="activite" class="cache">Activité</label>
    <select id="activite" name="activite">
        <option value="">Activité : Toutes</option>
        <option value="30_jours" <?= $activite == '30_jours' ? 'selected' : '' ?>>Activité : 30 jours</option>
        <option value="sans_commande" <?= $activite == 'sans_commande' ? 'selected' : '' ?>>Sans commande</option>
    </select>

    <span class="espace"></span>
    <label for="tri">Trier par</label>
    <select id="tri" name="tri">
        <option value="nom" <?= $tri == 'nom' ? 'selected' : '' ?>>Nom</option>
        <option value="email" <?= $tri == 'email' ? 'selected' : '' ?>>E-mail</option>
        <option value="activite" <?= $tri == 'activite' ? 'selected' : '' ?>>Dernière activité</option>
    </select>
    <label for="sens" class="cache">Ordre</label>
    <select id="sens" name="sens">
        <option value="ASC" <?= $sens == 'ASC' ? 'selected' : '' ?>>Croissant ↑</option>
        <option value="DESC" <?= $sens == 'DESC' ? 'selected' : '' ?>>Décroissant ↓</option>
    </select>
    <button type="submit" class="bouton bouton-clair">Rechercher</button>
</form>

<?php if (!$clients): ?>
    <p class="vide">
        <strong>Aucun client trouvé.</strong>
        Modifiez la recherche ou <a href="/clients/nouveau"><strong>ajoutez ce client</strong></a>.
    </p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead>
                <tr><th>Nom</th><th>E-mail</th><th>Téléphone</th><th>Dernière activité</th></tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><a href="/clients/<?= (int) $client['id'] ?>"><strong><?= e($client['nom']) ?></strong></a></td>
                        <td><?= e($client['email'] ?: '—') ?></td>
                        <td><?= e($client['telephone'] ?: '—') ?></td>
                        <td><?= e(date_ou_aujourdhui($client['derniere_activite'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

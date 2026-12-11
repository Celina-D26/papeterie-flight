<?php
$fil = [['Accueil', '/'], ['Commandes', null]];
require __DIR__ . '/../partials/entete.php';
$filtres = ['q' => $q, 'periode' => $periode, 'statut' => $statut, 'client' => $client, 'retard' => $enRetard ? '1' : ''];
?>

<div class="entete-page">
    <div>
        <h1>Commandes</h1>
        <p class="discret"><?= (int) $enCours ?> commande(s) en cours.</p>
    </div>
    <a class="bouton" href="/commandes/nouvelle">+ Nouvelle commande</a>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<?php if ($enRetard): ?>
    <p class="alerte alerte-info" role="status">
        ⏱ Filtre actif : commandes en cours depuis plus de <?= (int) Commande::JOURS_RETARD ?> jours.
        <a href="/commandes"><strong>Voir toutes les commandes</strong></a>
    </p>
<?php endif; ?>

<form class="filtres" method="get" action="/commandes">
    <?php if ($enRetard): ?><input type="hidden" name="retard" value="1"><?php endif; ?>
    <label for="q" class="cache">Rechercher</label>
    <input type="search" id="q" name="q" data-recherche-auto value="<?= e($q) ?>" placeholder="Référence ou client…">

    <label for="periode" class="cache">Période</label>
    <select id="periode" name="periode">
        <option value="0">Période : Toutes</option>
        <option value="7" <?= $periode == 7 ? 'selected' : '' ?>>Période : 7 jours</option>
        <option value="30" <?= $periode == 30 ? 'selected' : '' ?>>Période : 30 jours</option>
        <option value="90" <?= $periode == 90 ? 'selected' : '' ?>>Période : 90 jours</option>
    </select>

    <label for="statut" class="cache">Statut</label>
    <select id="statut" name="statut">
        <option value="">Statut : Tous</option>
        <option value="en_cours" <?= $statut == 'en_cours' ? 'selected' : '' ?>>Statut : En cours</option>
        <option value="payee" <?= $statut == 'payee' ? 'selected' : '' ?>>Statut : Payée</option>
        <option value="annulee" <?= $statut == 'annulee' ? 'selected' : '' ?>>Statut : Annulée</option>
    </select>

    <label for="client" class="cache">Client</label>
    <select id="client" name="client">
        <option value="0">Client : Tous</option>
        <?php foreach ($clients as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= $client == $c['id'] ? 'selected' : '' ?>>Client : <?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bouton bouton-clair">Rechercher</button>
</form>

<?php if (!$commandes): ?>
    <p class="vide"><strong>Aucune commande trouvée.</strong> Modifiez les filtres ou créez une commande.</p>
<?php else: ?>
    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Référence</th><th>Client</th><th>Date ↓</th>
                    <th class="droite">Lignes</th><th class="droite">Total</th><th>Statut</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><strong><?= reference_commande($commande['id']) ?></strong></td>
                        <td><?= e($commande['client']) ?></td>
                        <td><?= date_fr($commande['cree_le']) ?></td>
                        <td class="droite"><?= (int) $commande['lignes'] ?></td>
                        <td class="droite"><?= prix($commande['total']) ?></td>
                        <td><?= badge_statut($commande['statut']) ?></td>
                        <td><a class="bouton bouton-petit bouton-clair" href="/commandes/<?= (int) $commande['id'] ?>">Détail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

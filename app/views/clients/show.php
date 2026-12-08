<?php
$fil = [['Accueil', '/'], ['Clients', '/clients'], [$client['nom'], null]];
require __DIR__ . '/../partials/entete.php';
$nombreCommandes = count($commandes);
$estGestionnaire = (role_connecte() === 'gestionnaire');
?>

<div class="entete-page">
    <div>
        <a href="/clients" class="lien-retour">‹ Retour à la liste</a>
        <h1><?= e($client['nom']) ?></h1>
        <p class="discret">Client depuis <?= e(mois_annee($client['cree_le'])) ?></p>
    </div>
    <div class="actions">
        <a class="bouton bouton-clair" href="/clients/<?= (int) $client['id'] ?>/modifier">✎ Modifier</a>
        <?php if ($estGestionnaire): ?>
            <button type="button" class="bouton bouton-danger-clair" data-ouvre="dialogue-suppression">Supprimer</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<div class="grille-fiche">
    <section class="carte">
        <h2>Coordonnées</h2>
        <dl class="coordonnees">
            <dt>E-mail</dt>
            <dd><?= e($client['email'] ?: 'Non renseigné') ?></dd>
            <dt>Téléphone</dt>
            <dd><?= e($client['telephone'] ?: 'Non renseigné') ?></dd>
            <dt>Adresse</dt>
            <dd><?= nl2br(e($client['adresse'] ?: 'Non renseignée')) ?></dd>
            <dt>Dernière activité</dt>
            <dd><?= $nombreCommandes > 0 ? e(date_fr($commandes[0]['cree_le'])) : 'Aucune commande' ?></dd>
        </dl>
    </section>

    <section class="carte">
        <div class="entete-carte">
            <h2>Commandes liées</h2>
            <span class="discret"><?= $nombreCommandes ?> commande(s)</span>
        </div>
        <?php if (!$commandes): ?>
            <p class="vide">Ce client n’a pas encore de commande.</p>
        <?php else: ?>
            <div class="tableau">
                <table>
                    <thead>
                        <tr><th>Référence</th><th>Date</th><th>Statut</th><th class="droite">Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><a href="/commandes/<?= (int) $commande['id'] ?>"><strong><?= reference_commande($commande['id']) ?></strong></a></td>
                                <td><?= date_fr($commande['cree_le']) ?></td>
                                <td><?= badge_statut($commande['statut']) ?></td>
                                <td class="droite"><?= prix($commande['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
if ($estGestionnaire) {
    require __DIR__ . '/../partials/dialogue_suppression_client.php';
}
require __DIR__ . '/../partials/pied.php';
?>

<?php
$fil = [['Accueil', '/'], ['Commandes', '/commandes'], [reference_commande($commande['id']), null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <a href="/commandes" class="lien-retour">‹ Retour aux commandes</a>
        <h1><?= reference_commande($commande['id']) ?> <?= badge_statut($commande['statut']) ?></h1>
        <p class="discret">
            Créée le <?= date_fr($commande['cree_le']) ?> par <?= e($commande['utilisateur']) ?>
            pour <a href="/clients/<?= (int) $commande['client_id'] ?>"><?= e($commande['client']) ?></a>
        </p>
    </div>
</div>

<?php if ($message): ?>
    <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
<?php endif; ?>

<section class="carte">
    <h2>Articles commandés</h2>
    <div class="tableau">
        <table>
            <thead>
                <tr><th>Produit</th><th class="droite">Prix unitaire</th><th class="droite">Quantité</th><th class="droite">Total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($commande['lignes'] as $ligne): ?>
                    <tr>
                        <td><?= e($ligne['nom']) ?></td>
                        <td class="droite"><?= prix($ligne['prix_unitaire']) ?></td>
                        <td class="droite"><?= (int) $ligne['quantite'] ?></td>
                        <td class="droite"><?= prix($ligne['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="droite">Total de la commande</th>
                    <th class="droite"><?= prix($commande['total']) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</section>

<section class="carte espace-haut">
    <h2>Historique des statuts</h2>
    <ol class="historique">
        <?php foreach ($commande['historique'] as $etape): ?>
            <li>
                <span class="historique-date"><?= e(date('d/m/Y H:i', strtotime($etape['cree_le']))) ?></span>
                <span>
                    <?php if ($etape['ancien_statut'] === null): ?>
                        Création : <?= badge_statut($etape['nouveau_statut']) ?>
                    <?php else: ?>
                        <?= badge_statut($etape['ancien_statut']) ?> → <?= badge_statut($etape['nouveau_statut']) ?>
                    <?php endif; ?>
                </span>
                <span class="discret">par <?= e($etape['utilisateur']) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<?php if ($commande['statut'] === 'en_cours' && role_connecte() === 'gestionnaire'): ?>
    <form method="post" action="/commandes/<?= (int) $commande['id'] ?>/statut" class="actions espace-haut">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
        <button type="submit" name="statut" value="payee" class="bouton">Marquer comme payée</button>
        <button type="submit" name="statut" value="annulee" class="bouton bouton-danger-clair"
                data-confirmer="Annuler cette commande et remettre les articles en stock ?">Annuler la commande</button>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../partials/pied.php'; ?>

<?php
$fil = []; // pas de fil d'Ariane sur le tableau de bord
require __DIR__ . '/partials/entete.php';
$role = role_connecte();
?>

<?php if ($role === 'gestionnaire' || $role === 'utilisateur'): ?>
    <?php if ($message): ?>
        <p class="alerte alerte-succes" role="status">✓ <?= e($message) ?></p>
    <?php endif; ?>
    <?php
    // Hauteur des barres du graphique : la plus grande valeur = 100 %.
    $maximum = 1;
    foreach ($barres as $barre) {
        $maximum = max($maximum, $barre['valeur']);
    }
    ?>
    <div class="entete-page">
        <div>
            <h1>Tableau de bord</h1>
            <p class="discret">Vue d’ensemble de l’activité de la papeterie.</p>
        </div>
<<<<<<< HEAD
        <form method="get" action="/tableau-de-bord">
=======
        <form method="get" action="/tableau-de-bord" class="filtre-periode">
>>>>>>> origin/feature/Frontend
            <label for="semaines" class="cache">Période</label>
            <select id="semaines" name="semaines" data-envoi-auto>
                <option value="4" <?= $semaines == 4 ? 'selected' : '' ?>>Période : 4 dernières semaines</option>
                <option value="6" <?= $semaines == 6 ? 'selected' : '' ?>>Période : 6 dernières semaines</option>
                <option value="12" <?= $semaines == 12 ? 'selected' : '' ?>>Période : 12 dernières semaines</option>
            </select>
            <button type="submit" class="bouton">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                Rechercher
            </button>
        </form>
    </div>

    <div class="grille-4">
        <div class="carte indicateur">
            <span class="indicateur-icone ind-vert"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="discret">Clients actifs</span>
            <strong><?= (int) $nombreClients ?></strong>
            <small class="discret">+<?= (int) $clientsCeMois ?> ce mois-ci</small>
        </div>
        <div class="carte indicateur">
            <span class="indicateur-icone ind-orange"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg></span>
            <span class="discret">Produits actifs</span>
            <strong><?= (int) $nombreProduits ?></strong>
            <small class="discret"><?= (int) $stockBas ?> en stock bas</small>
        </div>
        <div class="carte indicateur">
            <span class="indicateur-icone ind-bleu"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/></svg></span>
            <span class="discret">Commandes en cours</span>
            <strong><?= (int) $enCours ?></strong>
            <small class="discret"><?= (int) $aPreparer ?> à préparer aujourd’hui</small>
        </div>
        <div class="carte indicateur">
<<<<<<< HEAD
=======
            <span class="indicateur-icone ind-terre"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20"/><path d="M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
>>>>>>> origin/feature/Frontend
            <span class="discret">Chiffre d’affaires payé</span>
            <strong><?= prix($chiffreAffaires) ?></strong>
            <small class="discret">Sur la période sélectionnée</small>
        </div>
    </div>

    <div class="grille-2">
        <section class="carte">
            <h2>Commandes par semaine</h2>
            <div class="graphique" role="img" aria-label="Graphique du nombre de commandes">
                <?php foreach ($barres as $i => $barre): ?>
                    <div class="barre-colonne">
                        <span class="barre-valeur"><?= (int) $barre['valeur'] ?></span>
                        <?php
                        // Plus la semaine est récente, plus la barre est foncée.
                        $opacite = 0.4 + 0.6 * ($i + 1) / count($barres);
                        ?>
                        <div class="barre-graphique" style="height: <?= max(2, round(100 * $barre['valeur'] / $maximum)) ?>%; opacity: <?= round($opacite, 2) ?>"></div>
                        <span class="barre-label"><?= e($barre['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="carte">
            <div class="entete-carte">
                <h2>Commandes récentes</h2>
                <a href="/commandes"><strong>Tout voir</strong></a>
            </div>
            <?php if (!$recentes): ?>
                <p class="vide">Aucune commande pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Réf.</th><th>Client</th><th>Date</th>
                            <th class="droite">Total</th><th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentes as $commande): ?>
                            <tr>
                                <td><a href="/commandes/<?= (int) $commande['id'] ?>"><strong><?= reference_commande($commande['id']) ?></strong></a></td>
                                <td><?= e($commande['client']) ?></td>
                                <td><?= date_fr($commande['cree_le']) ?></td>
                                <td class="droite"><?= prix($commande['total']) ?></td>
                                <td><?= badge_statut($commande['statut']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </div>

    <p class="raccourcis">
        <span class="discret"><strong>Raccourcis</strong></span>
        <a class="bouton" href="/commandes/nouvelle">+ Nouvelle commande</a>
        <a class="bouton bouton-clair" href="/clients/nouveau">+ Nouveau client</a>
        <a class="bouton bouton-clair" href="/produits?stock=bas">Voir le stock bas</a>
    </p>

<?php elseif ($role === 'administrateur'): ?>
    <div class="entete-page">
        <div>
            <h1>Bonjour <?= e($_SESSION['utilisateur']['nom']) ?></h1>
            <p class="discret">Gérez les comptes et les rôles de l’application.</p>
        </div>
    </div>
    <a class="bouton" href="/administration/comptes">Gérer les comptes</a>

<?php endif; ?>

<?php require __DIR__ . '/partials/pied.php'; ?>

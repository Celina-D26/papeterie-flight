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
            <h1><?= e(t('menu.tableau_de_bord')) ?></h1>
            <p class="discret"><?= e(t('accueil.sous_titre')) ?></p>
        </div>

        <form method="get" action="/tableau-de-bord" class="filtre-periode">
            <label for="semaines" class="cache"><?= e(t('accueil.periode')) ?></label>
            <select id="semaines" name="semaines" data-envoi-auto>
                <option value="4" <?= $semaines == 4 ? 'selected' : '' ?>><?= e(t('accueil.periode_n', ['n' => 4])) ?></option>
                <option value="6" <?= $semaines == 6 ? 'selected' : '' ?>><?= e(t('accueil.periode_n', ['n' => 6])) ?></option>
                <option value="12" <?= $semaines == 12 ? 'selected' : '' ?>><?= e(t('accueil.periode_n', ['n' => 12])) ?></option>
            </select>
            <button type="submit" class="bouton">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <?= e(t('accueil.rechercher')) ?>
            </button>
        </form>
    </div>

    <?php
    // Alertes : chaque ligne a une icône ET un texte (la couleur n'est jamais seule) et un lien vers la liste filtrée.
    $alertes = [];
    if ($stockBas > 0) {
        $alertes[] = [
            'classe' => 'alerte-ligne-rouge',
            'icone' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            'type' => t('alerte.stock_bas'),
            'texte' => t('alerte.stock_bas_texte', ['n' => (int) $stockBas, 'seuil' => Produit::STOCK_BAS]),
            'lien' => '/produits?stock=bas',
            'action' => t('alerte.voir_produits'),
        ];
    }
    if ($enRetard > 0) {
        $alertes[] = [
            'classe' => 'alerte-ligne-orange',
            'icone' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'type' => t('alerte.retard'),
            'texte' => t('alerte.retard_texte', ['n' => (int) $enRetard, 'jours' => Commande::JOURS_RETARD]),
            'lien' => '/commandes?retard=1',
            'action' => t('alerte.voir_commandes'),
        ];
    }
    ?>
    <section class="alertes" aria-label="<?= e(t('alerte.titre')) ?>">
        <?php if (!$alertes): ?>
            <p class="alerte-ligne alerte-ligne-vert">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span><strong><?= e(t('alerte.aucune')) ?></strong> <?= e(t('alerte.aucune_detail')) ?></span>
            </p>
        <?php endif; ?>
        <?php foreach ($alertes as $alerte): ?>
            <p class="alerte-ligne <?= $alerte['classe'] ?>" role="status">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><?= $alerte['icone'] ?></svg>
                <span><strong><?= e($alerte['type']) ?> :</strong> <?= e($alerte['texte']) ?></span>
                <a href="<?= e($alerte['lien']) ?>"><strong><?= e($alerte['action']) ?> ›</strong></a>
            </p>
        <?php endforeach; ?>
    </section>

    <div class="grille-4">
        <div class="carte indicateur">
            <span class="indicateur-icone ind-vert"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="discret"><?= e(t('accueil.clients_actifs')) ?></span>
            <strong><?= (int) $nombreClients ?></strong>
            <small class="discret"><?= e(t('accueil.ce_mois', ['n' => (int) $clientsCeMois])) ?></small>
        </div>
        <div class="carte indicateur">
            <span class="indicateur-icone ind-orange"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg></span>
            <span class="discret"><?= e(t('accueil.produits_actifs')) ?></span>
            <strong><?= (int) $nombreProduits ?></strong>
            <small class="discret"><?= e(t('accueil.en_stock_bas', ['n' => (int) $stockBas])) ?></small>
        </div>
        <div class="carte indicateur">
            <span class="indicateur-icone ind-bleu"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/></svg></span>
            <span class="discret"><?= e(t('accueil.commandes_en_cours')) ?></span>
            <strong><?= (int) $enCours ?></strong>
            <small class="discret"><?= e(t('accueil.a_preparer', ['n' => (int) $aPreparer])) ?></small>
        </div>
        <div class="carte indicateur">

            <span class="indicateur-icone ind-terre"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20"/><path d="M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            <span class="discret"><?= e(t('accueil.chiffre_affaires')) ?></span>
            <strong><?= prix($chiffreAffaires) ?></strong>
            <small class="discret"><?= e(t('accueil.sur_la_periode')) ?></small>
        </div>
    </div>

    <div class="grille-2">
        <section class="carte">
            <h2><?= e(t('accueil.commandes_par_semaine')) ?></h2>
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
                <h2><?= e(t('accueil.commandes_recentes')) ?></h2>
                <a href="/commandes"><strong><?= e(t('accueil.tout_voir')) ?></strong></a>
            </div>
            <?php if (!$recentes): ?>
                <p class="vide"><?= e(t('accueil.aucune_commande')) ?></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th><?= e(t('accueil.col_ref')) ?></th><th><?= e(t('accueil.col_client')) ?></th><th><?= e(t('accueil.col_date')) ?></th>
                            <th class="droite"><?= e(t('accueil.col_total')) ?></th><th><?= e(t('accueil.col_statut')) ?></th>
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
        <span class="discret"><strong><?= e(t('accueil.raccourcis')) ?></strong></span>
        <a class="bouton" href="/commandes/nouvelle"><?= e(t('accueil.nouvelle_commande')) ?></a>
        <a class="bouton bouton-clair" href="/clients/nouveau"><?= e(t('accueil.nouveau_client')) ?></a>
        <a class="bouton bouton-clair" href="/produits?stock=bas"><?= e(t('accueil.voir_stock_bas')) ?></a>
    </p>

<?php elseif ($role === 'administrateur'): ?>
    <div class="entete-page">
        <div>
            <h1><?= e(t('accueil.bonjour', ['nom' => $_SESSION['utilisateur']['nom']])) ?></h1>
            <p class="discret"><?= e(t('accueil.admin_sous_titre')) ?></p>
        </div>
    </div>
    <a class="bouton" href="/administration/comptes"><?= e(t('accueil.gerer_comptes')) ?></a>

<?php endif; ?>

<?php require __DIR__ . '/partials/pied.php'; ?>

<?php
// Boîte de dialogue "Supprimer ce client ?" (ouverte par un bouton data-ouvre="dialogue-suppression").
// Variables : $client, $nombreCommandes.
?>
<dialog id="dialogue-suppression" class="dialogue">
    <h2>Supprimer ce client ?</h2>
    <p>
        <?= e($client['nom']) ?> sera déplacé dans la corbeille et retiré de la liste des clients.
        <?php if ($nombreCommandes > 0): ?>
            Ses <?= (int) $nombreCommandes ?> commande(s) resteront visibles dans l’historique.
        <?php endif; ?>
        Vous pourrez le restaurer depuis la corbeille.
    </p>
    <form method="post" action="/clients/<?= (int) $client['id'] ?>/supprimer" class="actions actions-fin">
        <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
        <button type="button" class="bouton bouton-clair" data-ferme>Annuler</button>
        <button type="submit" class="bouton bouton-danger">Mettre à la corbeille</button>
    </form>
</dialog>

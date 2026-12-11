<?php
$fil = [['Accueil', '/'], ['Boîte mail', null]];
require __DIR__ . '/../partials/entete.php';
?>

<div class="entete-page">
    <div>
        <h1>Boîte mail (simulée)</h1>
        <p class="discret">Les e-mails ne partent pas vraiment : ils sont écrits dans <code>database/emails.log</code> et affichés ici pour la démonstration.</p>
    </div>
</div>

<div class="colonne-profil">
    <?php if (!$messages): ?>
        <p class="vide">Aucun e-mail pour ton adresse.</p>
    <?php endif; ?>
    <?php foreach ($messages as $message): ?>
        <section class="carte espace-haut">
            <p class="discret">À : <?= e($message['a']) ?> · <?= e($message['date']) ?></p>
            <h2><?= e($message['sujet']) ?></h2>
            <?php
            // Le texte est protégé par e() ; seuls les liens vers notre site deviennent cliquables.
            $texte = e($message['corps']);
            $texte = preg_replace('#(https?://[^\s<]+/verification-email/[a-f0-9]{64})#', '<a href="$1">$1</a>', $texte);
            ?>
            <p style="white-space: pre-wrap; word-break: break-all;"><?= $texte ?></p>
        </section>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../partials/pied.php'; ?>

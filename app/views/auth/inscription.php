<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Inscription · Papeterie</title><body>
<?php require __DIR__ . '/../partials/navigation.php'; ?><main><h1>Créer un compte</h1>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<form method="post" action="/inscription"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(jeton_csrf(),ENT_QUOTES,'UTF-8') ?>">
<label>Nom <input name="nom" autocomplete="name" required></label><label>E-mail <input type="email" name="email" autocomplete="email" required></label><label>Mot de passe (10 caractères minimum) <input type="password" name="mot_de_passe" minlength="10" autocomplete="new-password" required></label><button>Créer mon compte</button></form></main></body></html>

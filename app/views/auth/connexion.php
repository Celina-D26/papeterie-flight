<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Connexion · Papeterie</title><body>
<?php require __DIR__ . '/../partials/navigation.php'; ?><main><h1>Connexion</h1>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<form method="post" action="/connexion"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(jeton_csrf(),ENT_QUOTES,'UTF-8') ?>">
<label>E-mail <input type="email" name="email" autocomplete="email" required></label><label>Mot de passe <input type="password" name="mot_de_passe" autocomplete="current-password" required></label><button>Se connecter</button></form></main></body></html>

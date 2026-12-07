<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Mon profil · Papeterie</title><body>
<?php require __DIR__ . '/../partials/navigation.php'; ?><main><h1>Mon profil</h1>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?><?php if ($succes): ?><p role="status"><?= htmlspecialchars($succes,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<p>Rôle : <?= htmlspecialchars($_SESSION['utilisateur']['role'],ENT_QUOTES,'UTF-8') ?> (modifiable uniquement par un administrateur)</p>
<form method="post" action="/profil"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(jeton_csrf(),ENT_QUOTES,'UTF-8') ?>">
<label>Nom <input name="nom" value="<?= htmlspecialchars($_SESSION['utilisateur']['nom'],ENT_QUOTES,'UTF-8') ?>" required></label><label>E-mail <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['utilisateur']['email'],ENT_QUOTES,'UTF-8') ?>" required></label>
<fieldset><legend>Changer le mot de passe (facultatif)</legend><label>Mot de passe actuel <input type="password" name="ancien_mot_de_passe" autocomplete="current-password"></label><label>Nouveau mot de passe <input type="password" name="nouveau_mot_de_passe" minlength="10" autocomplete="new-password"></label></fieldset><button>Enregistrer</button></form></main></body></html>

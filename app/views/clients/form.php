<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/style.css"><title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></title></head><body><main>
<p><a href="/clients">Retour à la liste</a></p><h1><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
<?php if ($errors): ?><div role="alert"><p>Corrige les erreurs suivantes :</p><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= isset($client['id']) ? '/clients/' . (int) $client['id'] . '/modifier' : '/clients' ?>">
<input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
<label for="nom">Nom *</label><input id="nom" name="nom" required maxlength="120" value="<?= htmlspecialchars((string) ($client['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
<label for="email">E-mail</label><input id="email" name="email" type="email" maxlength="254" value="<?= htmlspecialchars((string) ($client['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
<label for="telephone">Téléphone</label><input id="telephone" name="telephone" maxlength="40" value="<?= htmlspecialchars((string) ($client['telephone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
<label for="adresse">Adresse</label><textarea id="adresse" name="adresse" maxlength="500"><?= htmlspecialchars((string) ($client['adresse'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
<button type="submit">Enregistrer</button> <a href="/clients">Annuler</a></form></main></body></html>

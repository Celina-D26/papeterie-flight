<?php
// Réinitialisation en 3 étapes. Variables : $etape (1, 2 ou 3), $erreur, $email, $codeDemo.
require __DIR__ . '/../partials/entete_simple.php';
?>

<div class="logo logo-grand"><span class="logo-icone"></span>Papeterie</div>

<section class="carte carte-etroite">
    <h1>Mot de passe oublié</h1>

    <ol class="etapes" aria-label="Étapes">
        <li class="<?= $etape === 1 ? 'en-cours' : 'faite' ?>">Code</li>
        <li class="<?= $etape === 2 ? 'en-cours' : ($etape > 2 ? 'faite' : '') ?>">Vérification</li>
        <li class="<?= $etape === 3 ? 'en-cours' : '' ?>">Nouveau mot de passe</li>
    </ol>

    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert" tabindex="-1" data-focus-erreur>✕ <?= e($erreur) ?></p>
    <?php endif; ?>

    <?php if ($etape === 1): ?>
        <p class="discret">Saisis ton adresse e-mail puis génère un code. Il est valable <?= e(AuthController::dureeCodeEnTexte()) ?> et ne sert qu’une fois.</p>
        <form method="post" action="/mot-de-passe-oublie">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nom@exemple.mg" autocomplete="email" required autofocus>
            </div>
            <button type="submit" class="bouton bouton-large" data-attente="Génération…">Générer le code</button>
        </form>

    <?php elseif ($etape === 2): ?>
        <?php if ($codeDemo): ?>
            <p class="alerte alerte-succes" role="status">✓ Code généré pour <strong><?= e($email) ?></strong>. Copie-le puis colle-le ci-dessous.</p>
            <div class="code-jeton">
                <code id="code-genere"><?= e($codeDemo) ?></code>
                <button type="button" class="copier" data-copier="code-genere" aria-label="Copier le code" title="Copier le code">
                    <svg class="icone-copie" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    <svg class="icone-ok" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </button>
            </div>
            <p class="aide" id="copie-etat" role="status" aria-live="polite">Mode démonstration : l’e-mail est simulé, le code s’affiche ici.</p>
        <?php else: ?>
            <p class="alerte alerte-succes" role="status">✓ Si un compte existe pour <strong><?= e($email) ?></strong>, un code vient d’être envoyé par e-mail.</p>
        <?php endif; ?>

        <form method="post" action="/mot-de-passe-oublie/verifier" class="espace-haut">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <div class="champ">
                <label for="code">Entrer le code</label>
                <input type="text" id="code" name="code" autocomplete="off" spellcheck="false" maxlength="64" placeholder="Colle le code ici" required>
            </div>
            <button type="submit" class="bouton bouton-large" data-attente="Vérification…">Vérifier le code</button>
        </form>
        <p class="pied-carte"><a href="/mot-de-passe-oublie?recommencer=1">Recommencer avec un autre code</a></p>

    <?php else: ?>
        <p class="alerte alerte-succes" role="status">✓ Code correct. Choisis ton nouveau mot de passe.</p>
        <form method="post" action="/mot-de-passe-oublie/nouveau">
            <input type="hidden" name="_csrf" value="<?= e(jeton_csrf()) ?>">
            <?php
            $id = 'nouveau';
            $nom = 'nouveau_mot_de_passe';
            $libelle = 'Nouveau mot de passe';
            $autocomplete = 'new-password';
            $aide = 'Au moins 8 caractères, avec une lettre et un chiffre.';
            $minimum = 8;
            require __DIR__ . '/../partials/champ_mot_de_passe.php';
            ?>
            <button type="submit" class="bouton bouton-large" data-attente="Enregistrement…">Enregistrer le mot de passe</button>
        </form>
    <?php endif; ?>

    <p class="pied-carte"><a href="/connexion"><strong>Retour à la connexion</strong></a></p>
</section>

<?php require __DIR__ . '/../partials/pied_simple.php'; ?>

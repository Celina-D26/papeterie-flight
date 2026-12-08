<?php
// Champ mot de passe avec une icône "œil" pour afficher ou masquer ce qu'on tape.
// Variables : $id, $nom (attribut name), $libelle, $autocomplete, $aide (facultatif), $minimum (facultatif).
?>
<div class="champ">
    <label for="<?= e($id) ?>"><?= e($libelle) ?></label>
    <div class="champ-oeil">
        <input type="password" id="<?= e($id) ?>" name="<?= e($nom) ?>"
               autocomplete="<?= e($autocomplete) ?>" required
               <?= !empty($minimum) ? 'minlength="' . (int) $minimum . '"' : '' ?>>
        <button type="button" class="oeil" data-oeil="<?= e($id) ?>"
                aria-label="Afficher le mot de passe" aria-pressed="false">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                <circle cx="12" cy="12" r="3"></circle>
                <line class="oeil-barre" x1="3" y1="21" x2="21" y2="3"></line>
            </svg>
        </button>
    </div>
    <?php if (!empty($aide)): ?><p class="aide"><?= e($aide) ?></p><?php endif; ?>
</div>

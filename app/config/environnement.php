<?php
// Charge les variables locales de .env sans écraser celles du serveur.
function charger_environnement(): void
{
    $fichier = dirname(__DIR__, 2) . '/.env';
    if (!is_file($fichier) || !is_readable($fichier)) {
        return;
    }

    foreach (file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ligne) {
        $ligne = trim($ligne);
        if ($ligne === '' || str_starts_with($ligne, '#') || !str_contains($ligne, '=')) {
            continue;
        }

        [$nom, $valeur] = explode('=', $ligne, 2);
        $nom = trim($nom);
        $valeur = trim($valeur);
        if ($nom === '' || getenv($nom) !== false) {
            continue;
        }

        if (strlen($valeur) >= 2 && (($valeur[0] === '"' && substr($valeur, -1) === '"') || ($valeur[0] === "'" && substr($valeur, -1) === "'"))) {
            $valeur = substr($valeur, 1, -1);
        }

        putenv($nom . '=' . $valeur);
        $_ENV[$nom] = $valeur;
    }
}

charger_environnement();

<?php

declare(strict_types=1);

/** Crée une connexion PDO SQLite configurée pour l'application. */
function connexion_base(): PDO
{
    $chemin = dirname(__DIR__, 2) . '/database/papeterie.sqlite';
    $dossier = dirname($chemin);

    if (!is_dir($dossier) && !mkdir($dossier, 0775, true) && !is_dir($dossier)) {
        throw new RuntimeException('Impossible de créer le dossier de la base de données.');
    }

    $pdo = new PDO('sqlite:' . $chemin, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

/** Initialise les tables et les données de démonstration à la première connexion. */
function initialiser_base(PDO $pdo): void
{
    $pdo->exec(file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql'));
    $pdo->exec(file_get_contents(dirname(__DIR__, 2) . '/database/seed.sql'));
}

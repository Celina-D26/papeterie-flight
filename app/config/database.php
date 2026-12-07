<?php
// Connexion à la base SQLite et création des tables.

function connexion_base($fichier = null)
{
    if ($fichier === null) {
        $fichier = __DIR__ . '/../../database/papeterie.sqlite';
    }

    $pdo = new PDO('sqlite:' . $fichier);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

// Crée les tables si elles n'existent pas, puis ajoute les données
// de démonstration seulement quand la base est vide.
function initialiser_base($pdo)
{
    $dossier = __DIR__ . '/../../database';
    $pdo->exec(file_get_contents($dossier . '/schema.sql'));

    $nombre = $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();
    if ($nombre == 0) {
        $pdo->exec(file_get_contents($dossier . '/seed.sql'));
    }
}

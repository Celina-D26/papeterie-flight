<?php
// Connexion à la base SQLite et création des tables.

function connexion_base($fichier = null)
{
    if ($fichier === null) {
        // PAPETERIE_BASE permet aux tests de viser une base jetable au lieu de la vraie.
        $fichier = getenv('PAPETERIE_BASE') ?: __DIR__ . '/../../database/papeterie.sqlite';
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

    migrer_verification_email($pdo);
    rattraper_historique_statuts($pdo);

    $nombre = $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();
    if ($nombre == 0) {
        $pdo->exec(file_get_contents($dossier . '/seed.sql'));
    }
}

// Bases créées avant la vérification d'e-mail : on ajoute les colonnes manquantes.
// Les comptes déjà existants sont considérés comme vérifiés (on ne les bloque pas).
function migrer_verification_email($pdo)
{
    $colonnes = array_column($pdo->query('PRAGMA table_info(utilisateurs)')->fetchAll(), 'name');

    if (!in_array('email_en_attente', $colonnes)) {
        $pdo->exec('ALTER TABLE utilisateurs ADD COLUMN email_en_attente TEXT');
    }
    if (!in_array('email_verifie_le', $colonnes)) {
        $pdo->exec('ALTER TABLE utilisateurs ADD COLUMN email_verifie_le TEXT');
        $pdo->exec('UPDATE utilisateurs SET email_verifie_le = cree_le');
    }
}

// Commandes créées avant l'historique : une ligne « état connu » (ancien statut vide) par commande,
// pour que chaque commande ait au moins une ligne dans son historique. Sans effet ensuite.
function rattraper_historique_statuts($pdo)
{
    $pdo->exec(
        'INSERT INTO historique_statuts_commande (commande_id, ancien_statut, nouveau_statut, utilisateur_id, cree_le)
         SELECT id, NULL, statut, utilisateur_id, cree_le FROM commandes
         WHERE id NOT IN (SELECT commande_id FROM historique_statuts_commande)'
    );
}

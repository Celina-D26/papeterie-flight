<?php
// Journal des actions sensibles (table journal_audit).
// Règle : on n'écrit jamais de mot de passe, de jeton ni de code dans le journal.

// Actions connues : code => texte affiché. Sert aussi au filtre de /admin/journal.
function actions_journal()
{
    return [
        'connexion_echouee' => 'Connexion échouée',
        'connexion_bloquee' => 'Connexion bloquée (trop d’essais)',
        'client_supprime_logique' => 'Client supprimé (logique)',
        'produit_supprime_logique' => 'Produit retiré (logique)',
        'categorie_supprimee_definitive' => 'Catégorie supprimée (définitive)',
        'client_restaure' => 'Client restauré',
        'produit_restaure' => 'Produit restauré',
        'client_supprime_definitif' => 'Client supprimé (définitif)',
        'produit_supprime_definitif' => 'Produit supprimé (définitif)',
        'role_modifie' => 'Rôle modifié',
        'statut_commande_modifie' => 'Statut de commande modifié',
        'mot_de_passe_modifie' => 'Mot de passe modifié',
        'mot_de_passe_reinitialise' => 'Mot de passe réinitialisé',
    ];
}

// Enregistre une action. $utilisateurId : par défaut la personne connectée (null si visiteur).
// Une panne du journal ne doit pas bloquer l'action elle-même : l'erreur est seulement notée dans les logs PHP.
function journaliser($action, $details = null, $cibleType = null, $cibleId = null, $utilisateurId = false)
{
    if ($utilisateurId === false) {
        $utilisateurId = $_SESSION['utilisateur']['id'] ?? null;
    }

    // Texte propre : sans retour à la ligne ni caractère de contrôle, 200 caractères au plus.
    if ($details !== null) {
        $details = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $details);
        $details = mb_substr(trim($details), 0, 200);
    }

    try {
        Flight::get('pdo')->prepare(
            'INSERT INTO journal_audit (cree_le, action, utilisateur_id, cible_type, cible_id, details, adresse_ip)
             VALUES (:date, :action, :utilisateur, :type, :cible, :details, :ip)'
        )->execute([
            'date' => date('Y-m-d H:i:s'),
            'action' => $action,
            'utilisateur' => $utilisateurId,
            'type' => $cibleType,
            'cible' => $cibleId !== null ? (int) $cibleId : null,
            'details' => $details,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $erreur) {
        error_log('Journal : ' . $erreur->getMessage());
    }
}

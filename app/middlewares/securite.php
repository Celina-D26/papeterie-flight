<?php
// Fonctions de sécurité : jeton CSRF, connexion obligatoire, contrôle des rôles.

// Le jeton CSRF prouve qu'un formulaire vient bien de notre site.
function jeton_csrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifier_csrf()
{
    return isset($_POST['_csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['_csrf']);
}

// À appeler au début de chaque action qui reçoit un formulaire.
function exiger_csrf()
{
    if (!verifier_csrf()) {
        Flight::halt(400, 'Formulaire expiré. Recharge la page et réessaie.');
    }
}

function repondre_404($message = '')
{
    Flight::response()->status(404);
    Flight::render('404.php', ['titre' => 'Page introuvable', 'message' => $message]);
}

// Redirige vers la connexion si personne n'est connecté.
// Le rôle est relu dans la base à chaque fois : un changement de rôle s'applique tout de suite.
function exiger_connexion()
{
    if (empty($_SESSION['utilisateur'])) {
        Flight::redirect('/connexion');
        exit;
    }

    $pdo = Flight::get('pdo');
    $requete = $pdo->prepare('SELECT id, nom, email, role FROM utilisateurs WHERE id = :id');
    $requete->execute(['id' => $_SESSION['utilisateur']['id']]);
    $utilisateur = $requete->fetch();

    if (!$utilisateur) {
        unset($_SESSION['utilisateur']);
        Flight::redirect('/connexion');
        exit;
    }

    $_SESSION['utilisateur'] = $utilisateur;
}

// Refuse l'accès (403) si le rôle de la personne n'est pas dans la liste.
function exiger_roles($roles)
{
    exiger_connexion();

    if (!in_array($_SESSION['utilisateur']['role'], $roles)) {
        Flight::halt(403, 'Accès interdit : ton rôle ne permet pas d’ouvrir cette page.');
    }
}

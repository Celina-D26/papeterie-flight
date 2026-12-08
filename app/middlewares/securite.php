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

// Jeton à usage unique, utile pour les opérations qui ne doivent pas être répétées.
function nouveau_jeton_unique($usage)
{
    $cle = 'jetons_uniques_' . preg_replace('/[^a-zA-Z0-9_]/', '_', (string) $usage);
    $maintenant = time();
    foreach ($_SESSION[$cle] ?? [] as $jeton => $creation) {
        if ($creation < $maintenant - 3600) {
            unset($_SESSION[$cle][$jeton]);
        }
    }

    $jeton = bin2hex(random_bytes(32));
    $_SESSION[$cle][$jeton] = $maintenant;
    return $jeton;
}

function consommer_jeton_unique($usage, $jeton)
{
    $cle = 'jetons_uniques_' . preg_replace('/[^a-zA-Z0-9_]/', '_', (string) $usage);
    if (!is_string($jeton) || !isset($_SESSION[$cle][$jeton])) {
        return false;
    }

    $creation = $_SESSION[$cle][$jeton];
    unset($_SESSION[$cle][$jeton]);
    return $creation >= time() - 3600;
}

function repondre_404($message = '')
{
    Flight::response()->status(404);
    Flight::render('404.php', ['titre' => 'Page introuvable', 'message' => $message]);
}

// Redirige vers la connexion si personne n'est connecté.
// Le rôle est relu dans la base à chaque fois : un changement de rôle s'applique tout de suite.
function exiger_connexion($retour = null)
{
    if (empty($_SESSION['utilisateur'])) {
        if ($retour === null) {
            $retour = $_SERVER['REQUEST_URI'] ?? '/tableau-de-bord';
        }
        if (is_string($retour) && isset($retour[0]) && $retour[0] === '/' && substr($retour, 0, 2) !== '//'
            && strpos($retour, '\\') === false && strpos($retour, "\r") === false && strpos($retour, "\n") === false) {
            $_SESSION['retour_apres_connexion'] = $retour;
        }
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
function exiger_roles($roles, $retour = null)
{
    exiger_connexion($retour);

    if (!in_array($_SESSION['utilisateur']['role'], $roles)) {
        Flight::halt(403, 'Accès interdit : ton rôle ne permet pas d’ouvrir cette page.');
    }
}

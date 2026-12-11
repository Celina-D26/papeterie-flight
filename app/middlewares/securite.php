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

// Mémorise où mène un jeton déjà consommé (adresse de la ressource créée). Si la réponse du serveur
// se perd (coupure réseau) et que la personne réessaie avec le même formulaire, on la renvoie vers la
// ressource créée au premier envoi au lieu d'en créer une deuxième ou de lui montrer une erreur.
function memoriser_resultat_jeton($usage, $jeton, $adresse)
{
    if (is_string($jeton) && $jeton !== '') {
        $_SESSION['resultats_jetons'][$usage][$jeton] = $adresse;
        // On ne garde que les 20 derniers résultats par usage.
        $_SESSION['resultats_jetons'][$usage] = array_slice($_SESSION['resultats_jetons'][$usage], -20, null, true);
    }
}

function resultat_jeton($usage, $jeton)
{
    return is_string($jeton) ? ($_SESSION['resultats_jetons'][$usage][$jeton] ?? null) : null;
}

// Consomme le jeton d'un formulaire de création. Retourne true si c'est le premier envoi.
// Sinon : redirige vers le résultat du premier envoi s'il est connu, ou répond 409.
function exiger_premier_envoi($usage)
{
    $jeton = $_POST['_jeton_unique'] ?? null;
    if (consommer_jeton_unique($usage, $jeton)) {
        return true;
    }
    $deja = resultat_jeton($usage, $jeton);
    if ($deja !== null) {
        Flight::redirect($deja);
        return false;
    }
    Flight::halt(409, 'Ce formulaire a déjà été envoyé ou a expiré. Recharge la page avant de réessayer.');
    return false;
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
    // Les préférences (langue, notifications) sont relues dans la base à chaque page :
    // un changement fait depuis un autre navigateur s'applique tout de suite.
    $requete = $pdo->prepare(
        'SELECT u.id, u.nom, u.email, u.role, u.email_verifie_le, u.email_en_attente,
                COALESCE(p.langue, \'fr\') AS langue, COALESCE(p.notifications, 1) AS notifications
         FROM utilisateurs u LEFT JOIN preferences_utilisateur p ON p.utilisateur_id = u.id
         WHERE u.id = :id'
    );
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

    exiger_email_verifie();
}

// Tant que l'adresse e-mail n'est pas vérifiée, la personne peut se connecter et CONSULTER
// (listes, fiches, tableau de bord, profil), mais pas créer, modifier ni supprimer :
// tout envoi de formulaire et les pages "nouveau / nouvelle / modifier" sont refusés.
function exiger_email_verifie()
{
    if (!empty($_SESSION['utilisateur']['email_verifie_le'])) {
        return;
    }

    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $ecriture = ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET'
        || preg_match('#/(nouveau|nouvelle|modifier)$#', $chemin);

    if ($ecriture) {
        $_SESSION['flash_verification'] = 'Vérifie ton adresse e-mail pour créer ou modifier des données.';
        Flight::redirect('/verification-email');
        exit;
    }
}

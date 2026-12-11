<?php
// Contrôle des droits sur CHAQUE route, avec un vrai serveur PHP et une base jetable recréée de zéro.
// Lancer avec : php tests/droits.php
//
// Pour chaque route et chaque profil (anonyme, utilisateur, gestionnaire, administrateur) :
//  - un profil non autorisé doit recevoir 403 (connecté) ou une redirection vers /connexion (anonyme) ;
//  - un profil autorisé ne doit PAS être refusé (les envois POST autorisés ne sont pas exécutés : ils écriraient en base).
// Le script échoue aussi si une route de app/config/routes.php n'est pas dans la matrice ci-dessous :
// toute nouvelle route doit donc être déclarée ici, avec ses droits.

require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/config/database.php';

$racine = dirname(__DIR__);

// ----- Matrice des droits -----
$PUBLIC = ['anonyme', 'utilisateur', 'gestionnaire', 'administrateur'];
$CONNECTES = ['utilisateur', 'gestionnaire', 'administrateur'];
$EMPLOYES = ['utilisateur', 'gestionnaire'];
$GESTIONNAIRE = ['gestionnaire'];
$ADMIN = ['administrateur'];
$GEST_ADMIN = ['gestionnaire', 'administrateur'];

// 'méthode motif' => [adresse d'essai, profils autorisés, true si on peut exécuter l'envoi autorisé]
$matrice = [
    // Pages publiques
    'GET /connexion' => ['/connexion', $PUBLIC],
    'POST /connexion' => ['/connexion', null],
    'GET /inscription' => ['/inscription', $PUBLIC],
    'POST /inscription/code' => ['/inscription/code', null],
    'POST /inscription' => ['/inscription', null],
    'GET /mot-de-passe-oublie' => ['/mot-de-passe-oublie', $PUBLIC],
    'POST /mot-de-passe-oublie' => ['/mot-de-passe-oublie', null],
    'POST /mot-de-passe-oublie/verifier' => ['/mot-de-passe-oublie/verifier', null],
    'POST /mot-de-passe-oublie/nouveau' => ['/mot-de-passe-oublie/nouveau', null],
    'POST /deconnexion' => ['/deconnexion', null],
    'GET /verification-email/@jeton' => ['/verification-email/' . str_repeat('a', 64), $PUBLIC],
    'GET /' => ['/', $PUBLIC],
    'GET /produits' => ['/produits', $PUBLIC],
    'GET /produits/@id' => ['/produits/1', $PUBLIC],
    // Toute personne connectée
    'GET /tableau-de-bord' => ['/tableau-de-bord', $CONNECTES],
    'GET /profil' => ['/profil', $CONNECTES],
    'POST /profil' => ['/profil', $CONNECTES],
    'POST /profil/preferences' => ['/profil/preferences', $CONNECTES],
    'POST /profil/mot-de-passe' => ['/profil/mot-de-passe', $CONNECTES],
    'GET /verification-email' => ['/verification-email', $CONNECTES],
    'POST /verification-email/renvoyer' => ['/verification-email/renvoyer', $CONNECTES],
    'POST /verification-email/annuler' => ['/verification-email/annuler', $CONNECTES],
    'GET /boite-mail' => ['/boite-mail', $CONNECTES],
    // Clients : utilisateur et gestionnaire ; suppression : gestionnaire
    'GET /clients' => ['/clients', $EMPLOYES],
    'GET /clients/nouveau' => ['/clients/nouveau', $EMPLOYES],
    'POST /clients' => ['/clients', $EMPLOYES],
    'GET /clients/@id' => ['/clients/1', $EMPLOYES],
    'GET /clients/@id/modifier' => ['/clients/1/modifier', $EMPLOYES],
    'POST /clients/@id/modifier' => ['/clients/1/modifier', $EMPLOYES],
    'POST /clients/@id/supprimer' => ['/clients/1/supprimer', $GESTIONNAIRE],
    // Produits : écriture réservée au gestionnaire
    'GET /produits/nouveau' => ['/produits/nouveau', $GESTIONNAIRE],
    'POST /produits' => ['/produits', $GESTIONNAIRE],
    'GET /produits/@id/modifier' => ['/produits/1/modifier', $GESTIONNAIRE],
    'POST /produits/@id/modifier' => ['/produits/1/modifier', $GESTIONNAIRE],
    'POST /produits/@id/supprimer' => ['/produits/1/supprimer', $GESTIONNAIRE],
    // Catégories : gestionnaire
    'GET /categories' => ['/categories', $GESTIONNAIRE],
    'POST /categories' => ['/categories', $GESTIONNAIRE],
    'POST /categories/@id/nom' => ['/categories/1/nom', $GESTIONNAIRE],
    'POST /categories/@id/supprimer' => ['/categories/1/supprimer', $GESTIONNAIRE],
    // Commandes : utilisateur et gestionnaire ; changement de statut : gestionnaire
    'GET /commandes' => ['/commandes', $EMPLOYES],
    'GET /commandes/nouvelle' => ['/commandes/nouvelle', $EMPLOYES],
    'POST /commandes' => ['/commandes', $EMPLOYES],
    'GET /commandes/@id' => ['/commandes/1', $EMPLOYES],
    'POST /commandes/@id/statut' => ['/commandes/1/statut', $GESTIONNAIRE],
    // Administration
    'GET /administration/comptes' => ['/administration/comptes', $ADMIN],
    'POST /administration/comptes/@id/role' => ['/administration/comptes/1/role', $ADMIN],
    'GET /admin/journal' => ['/admin/journal', $ADMIN],
    // Corbeille : voir et restaurer (gestionnaire, administrateur), supprimer pour de bon (administrateur)
    'GET /corbeille' => ['/corbeille', $GEST_ADMIN],
    'POST /corbeille/@type/@id/restaurer' => ['/corbeille/clients/1/restaurer', $GEST_ADMIN],
    'POST /corbeille/@type/@id/supprimer' => ['/corbeille/clients/1/supprimer', $ADMIN],
];

$echecs = 0;
$verifications = 0;
function controle($condition, $message)
{
    global $echecs, $verifications;
    $verifications++;
    if (!$condition) {
        $echecs++;
        fwrite(STDERR, "ÉCHEC : $message\n");
    }
}

// ----- 1) Toutes les routes du fichier sont dans la matrice -----
preg_match_all("/Flight::route\\('(GET|POST) ([^']+)'/", file_get_contents($racine . '/app/config/routes.php'), $trouvees, PREG_SET_ORDER);
foreach ($trouvees as $route) {
    controle(isset($matrice[$route[1] . ' ' . $route[2]]), 'route non déclarée dans la matrice des droits : ' . $route[1] . ' ' . $route[2]);
}
foreach (array_keys($matrice) as $cle) {
    $existe = false;
    foreach ($trouvees as $route) {
        $existe = $existe || ($route[1] . ' ' . $route[2]) === $cle;
    }
    controle($existe, 'la matrice contient une route qui n\'existe plus : ' . $cle);
}

// ----- 2) Base jetable recréée de zéro à partir des scripts -----
$fichierBase = tempnam(sys_get_temp_dir(), 'papeterie_droits_');
$pdo = connexion_base($fichierBase);
try {
    initialiser_base($pdo);
    $baseOk = true;
} catch (Throwable $erreur) {
    $baseOk = false;
    fwrite(STDERR, 'Erreur de création de la base : ' . $erreur->getMessage() . "\n");
}
controle($baseOk, 'la base se crée de zéro à partir de schema.sql et seed.sql, sans erreur');

// ----- 3) Serveur PHP sur la base jetable -----
$port = random_int(20000, 29000);
$environnement = array_merge(getenv(), ['PAPETERIE_BASE' => $fichierBase]);
$serveur = proc_open(
    ['php', '-S', "127.0.0.1:$port", '-t', $racine . '/public', $racine . '/public/index.php'],
    [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
    $tubes, $racine, $environnement
);
for ($i = 0; $i < 50; $i++) {
    $socket = @fsockopen('127.0.0.1', $port, $no, $texte, 0.2);
    if ($socket) { fclose($socket); break; }
    usleep(100000);
}

// Requête HTTP sans suivre les redirections. Retourne ['code', 'lieu', 'cookie', 'corps'].
function requete($port, $methode, $chemin, $cookie = '', $champs = null)
{
    $entetes = "Cookie: $cookie\r\n";
    $contenu = '';
    if ($champs !== null) {
        $contenu = http_build_query($champs);
        $entetes .= "Content-Type: application/x-www-form-urlencoded\r\n";
    }
    $contexte = stream_context_create(['http' => [
        'method' => $methode, 'header' => $entetes, 'content' => $contenu,
        'ignore_errors' => true, 'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 10,
    ]]);
    $corps = @file_get_contents("http://127.0.0.1:$port$chemin", false, $contexte);
    $code = 0; $lieu = ''; $nouveauCookie = '';
    foreach (($http_response_header ?? []) as $ligne) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $ligne, $m)) { $code = (int) $m[1]; }
        if (stripos($ligne, 'Location:') === 0) { $lieu = trim(substr($ligne, 9)); }
        if (stripos($ligne, 'Set-Cookie: PHPSESSID=') === 0) { $nouveauCookie = 'PHPSESSID=' . explode(';', substr($ligne, 22))[0]; }
    }
    return ['code' => $code, 'lieu' => $lieu, 'cookie' => $nouveauCookie, 'corps' => (string) $corps];
}

function ouvrir_session($port, $email)
{
    $page = requete($port, 'GET', '/connexion');
    preg_match('/name="_csrf" value="([^"]+)"/', $page['corps'], $m);
    $reponse = requete($port, 'POST', '/connexion', $page['cookie'], [
        '_csrf' => $m[1] ?? '', 'email' => $email, 'mot_de_passe' => 'PapeterieDemo!2026',
    ]);
    return $reponse['cookie'] !== '' ? $reponse['cookie'] : $page['cookie'];
}

$cookies = [
    'anonyme' => '',
    'utilisateur' => ouvrir_session($port, 'utilisateur@papeterie.test'),
    'gestionnaire' => ouvrir_session($port, 'gestionnaire@papeterie.test'),
    'administrateur' => ouvrir_session($port, 'admin@papeterie.test'),
];
foreach (['utilisateur', 'gestionnaire', 'administrateur'] as $profil) {
    $test = requete($port, 'GET', '/profil', $cookies[$profil]);
    controle($test['code'] === 200, "connexion du profil $profil possible (code " . $test['code'] . ')');
}

// ----- 4) Chaque route, chaque profil -----
foreach ($matrice as $cle => [$adresse, $autorises]) {
    if ($autorises === null) {
        continue; // envois publics (connexion, inscription...) : pas de droits à contrôler
    }
    $methode = explode(' ', $cle)[0];
    foreach ($cookies as $profil => $cookie) {
        $estAutorise = in_array($profil, $autorises, true);
        if ($estAutorise && $methode === 'POST') {
            continue; // on n'exécute pas un envoi autorisé : il écrirait en base
        }
        $reponse = requete($port, $methode, $adresse, $cookie, $methode === 'POST' ? [] : null);
        $vers_connexion = $reponse['code'] === 303 && strpos($reponse['lieu'], '/connexion') !== false;

        if ($estAutorise) {
            controle($reponse['code'] !== 403 && !$vers_connexion && $reponse['code'] < 500, "$profil doit pouvoir faire $cle (code " . $reponse['code'] . ')');
        } elseif ($profil === 'anonyme') {
            controle($vers_connexion, "anonyme doit être renvoyé vers /connexion pour $cle (code " . $reponse['code'] . ')');
        } else {
            controle($reponse['code'] === 403, "$profil doit recevoir 403 pour $cle (code " . $reponse['code'] . ')');
        }
    }
}

// ----- 5) Un compte non vérifié ne peut ni créer ni modifier -----
$pdo->exec("UPDATE utilisateurs SET email_verifie_le = NULL WHERE email = 'gestionnaire@papeterie.test'");
$nonVerifie = requete($port, 'GET', '/clients/nouveau', $cookies['gestionnaire']);
controle($nonVerifie['code'] === 303 && strpos($nonVerifie['lieu'], '/verification-email') !== false, 'compte non vérifié : la page de création est refusée');
$nonVerifie = requete($port, 'POST', '/produits/1/supprimer', $cookies['gestionnaire'], []);
controle($nonVerifie['code'] === 303 && strpos($nonVerifie['lieu'], '/verification-email') !== false, 'compte non vérifié : un envoi (POST) est refusé');
$nonVerifie = requete($port, 'GET', '/clients', $cookies['gestionnaire']);
controle($nonVerifie['code'] === 200, 'compte non vérifié : la consultation reste possible');

// ----- Nettoyage -----
proc_terminate($serveur);
proc_close($serveur);
@unlink($fichierBase);

echo ($echecs === 0 ? 'Tous les contrôles de droits ont réussi' : "$echecs échec(s)") . " ($verifications contrôles, " . count($matrice) . " routes, 4 profils).\n";
exit($echecs === 0 ? 0 : 1);

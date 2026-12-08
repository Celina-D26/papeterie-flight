<?php
// Tests automatiques des modèles et de la sécurité, sur une base SQLite en mémoire.
// Lancer avec : php tests/run.php

require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/models/Utilisateur.php';
require __DIR__ . '/../app/models/Client.php';
require __DIR__ . '/../app/models/Produit.php';
require __DIR__ . '/../app/models/Commande.php';
require __DIR__ . '/../app/controllers/CommandeController.php';
require __DIR__ . '/../app/controllers/ProfilController.php';

// Faux Flight : au lieu d'envoyer une réponse, il lance une exception qu'on peut vérifier.
class Flight
{
    public static $pdo;
    public static $vueRendue;

    public static function render($vue, $donnees = [])
    {
        self::$vueRendue = [$vue, $donnees];
    }

    public static function get($cle)
    {
        return self::$pdo;
    }

    public static function halt($code, $message)
    {
        throw new RuntimeException($message, $code);
    }

    public static function redirect($adresse)
    {
        throw new RuntimeException('redirection ' . $adresse);
    }
}
require __DIR__ . '/../app/middlewares/securite.php';

function verifier($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, "ÉCHEC : $message\n");
        exit(1);
    }
    echo "OK : $message\n";
}

// Base en mémoire avec le schéma et les données de démonstration
require __DIR__ . '/../app/config/database.php';
$pdo = connexion_base(':memory:');
initialiser_base($pdo);
Flight::$pdo = $pdo;

$utilisateurs = new Utilisateur($pdo);
$clients = new Client($pdo);
$produits = new Produit($pdo);
$commandes = new Commande($pdo);

// ----- Données de démonstration -----
$gestionnaire = $utilisateurs->parEmail('gestionnaire@papeterie.test');
verifier(password_verify('PapeterieDemo!2026', $gestionnaire['mot_de_passe_hash']), 'le compte de démonstration a un mot de passe haché valide');
$nombre = $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();
initialiser_base($pdo);
verifier($pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn() == $nombre, 'les données de démonstration ne sont ajoutées qu’une fois');

// ----- Mots de passe -----
verifier(mot_de_passe_valide('abcdefg1'), 'un mot de passe de 8 caractères avec lettre et chiffre est accepté');
verifier(!mot_de_passe_valide('abcdefgh') && !mot_de_passe_valide('12345678') && !mot_de_passe_valide('abc1'), 'un mot de passe trop faible est refusé');

// ----- Utilisateurs -----
verifier($utilisateurs->creer('Test', 'test@example.test', 'MotDePasse123'), 'création d’un compte');
verifier(!$utilisateurs->creer('Test bis', 'test@example.test', 'MotDePasse123'), 'l’e-mail utilisateur est unique');
$test = $utilisateurs->parEmail('test@example.test');
verifier($test['role'] === 'utilisateur', 'un nouveau compte a le rôle utilisateur');
verifier($utilisateurs->changerRole($test['id'], 'gestionnaire'), 'attribution d’un rôle autorisé');
verifier(!$utilisateurs->changerRole($test['id'], 'roi'), 'un rôle inconnu est refusé');
$admin = $pdo->query("SELECT id FROM utilisateurs WHERE role = 'administrateur'")->fetchColumn();
verifier(!$utilisateurs->changerRole($admin, 'gestionnaire'), 'le dernier administrateur ne peut pas perdre son rôle');

verifier($utilisateurs->changerMotDePasse($test['id'], 'faux', 'NouveauMot123') === 'Le mot de passe actuel est incorrect.', 'ancien mot de passe incorrect refusé');
verifier($utilisateurs->changerMotDePasse($test['id'], 'MotDePasse123', 'court') !== null, 'nouveau mot de passe trop faible refusé');
verifier($utilisateurs->changerMotDePasse($test['id'], 'MotDePasse123', 'NouveauMot123') === null, 'changement du mot de passe');
verifier(password_verify('NouveauMot123', $utilisateurs->parEmail('test@example.test')['mot_de_passe_hash']), 'le nouveau mot de passe est bien haché');
verifier($utilisateurs->changerInfos($test['id'], 'Test Renommé', 'test@example.test') === null && $utilisateurs->parEmail('test@example.test')['nom'] === 'Test Renommé', 'changement du nom');
verifier($utilisateurs->changerInfos($test['id'], 'Test', 'admin@papeterie.test') !== null, 'un e-mail déjà pris est refusé');

// ----- Catégories -----
verifier($produits->creerCategorie('Temporaire'), 'création de catégorie');
$idTemp = $pdo->query("SELECT id FROM categories WHERE nom = 'Temporaire'")->fetchColumn();
verifier(!$produits->creerCategorie('Temporaire'), 'nom de catégorie unique');
verifier($produits->renommerCategorie($idTemp, 'Temporaire 2') && $produits->supprimerCategorie($idTemp), 'renommage et suppression d’une catégorie vide');
verifier(!$produits->supprimerCategorie(1), 'une catégorie utilisée par un produit est protégée');

// ----- Clients -----
$page = $clients->page(1, 6, '', 'nom', 'ASC');
verifier($page['total'] === 8 && count($page['items']) === 6, 'liste clients paginée');
verifier(count($clients->page(2, 6, '', 'nom', 'ASC')['items']) === 2, 'deuxième page de clients');
verifier($clients->page(1, 6, 'Soa', 'nom', 'ASC')['total'] === 1, 'recherche client');
verifier($clients->page(1, 6, '', 'nom', 'DESC')['items'][0]['nom'] === 'École Les Mimosas', 'tri décroissant des clients');
verifier($clients->page(1, 6, '', 'nom', 'ASC', 'sans_commande')['total'] === 0, 'filtre "sans commande"');
$nouveau = ['nom' => 'Client Test', 'telephone' => null, 'email' => 'client@example.test', 'adresse' => null];
$idClient = $clients->creer($nouveau);
verifier($clients->page(1, 6, '', 'nom', 'ASC', 'sans_commande')['total'] === 1, 'un client sans commande est trouvé');
$nouveau['nom'] = 'Client Modifié';
verifier($clients->modifier($idClient, $nouveau) && $clients->trouver($idClient)['nom'] === 'Client Modifié', 'modification d’un client');
verifier($clients->supprimer($idClient) && $clients->trouver($idClient) === null, 'suppression logique d’un client');
verifier(count($clients->commandes(1)) === 3, 'commandes d’un client');

// ----- Produits -----
verifier($produits->page(1, 6, '', 0, '', 'prix', 'DESC')['elements'][0]['nom'] === 'Stylo bille bleu (boîte de 50)', 'tri des produits par prix');
verifier($produits->page(1, 6, 'Crayon', 0, '', 'nom', 'ASC')['total'] === 1, 'recherche de produit');
verifier($produits->page(1, 6, '', 2, '', 'nom', 'ASC')['total'] === 3, 'filtre par catégorie');
verifier($produits->nombreStockBas() === 3 && $produits->page(1, 6, '', 0, 'bas', 'nom', 'ASC')['total'] === 3, 'comptage et filtre du stock bas');
$idStylo = 2;
$fiche = $produits->trouverAvecCategorie($idStylo);
verifier($fiche['nom'] === 'Stylo bille bleu (boîte de 50)' && $fiche['categorie'] === 'Écriture', 'fiche produit avec le nom de sa catégorie');
verifier($produits->trouverAvecCategorie(9999) === null, 'une fiche produit inexistante donne null (404)');

// ----- Commandes -----
$avant = $produits->trouver($idStylo)['stock'];
$idCommande = $commandes->creer(1, $gestionnaire['id'], [['produit_id' => $idStylo, 'quantite' => 2]]);
verifier($produits->trouver($idStylo)['stock'] == $avant - 2, 'une commande retire les articles du stock');
$fiche = $commandes->trouver($idCommande);
verifier($fiche['total'] == 36000 && count($fiche['lignes']) === 1, 'détail et total de la commande');

$refus = false;
try {
    $commandes->creer(1, $gestionnaire['id'], [['produit_id' => $idStylo, 'quantite' => 999]]);
} catch (Exception $e) {
    $refus = true;
}
verifier($refus && $produits->trouver($idStylo)['stock'] == $avant - 2, 'un stock insuffisant refuse la commande sans rien modifier');

$refus = false;
try {
    $commandes->creer(1, $gestionnaire['id'], []);
} catch (Exception $e) {
    $refus = true;
}
verifier($refus, 'une commande sans article est refusée');

verifier($commandes->page(1, 6, '', 'en_cours', 0, '')['total'] === 5, 'filtre par statut');
verifier($commandes->page(1, 6, 'Soa', '', 0, '')['total'] === 4, 'recherche par nom de client');
verifier($commandes->page(1, 6, '', '', 0, date('Y-m-d', strtotime('-7 days')))['total'] > 0, 'filtre par période');
verifier($commandes->page(1, 6, '', '', 0, '', 2)['total'] === 8 && $commandes->trouver($idCommande, 2) === null, 'un utilisateur ne voit que ses commandes');

// Le tri porte sur tout l'ensemble filtré, puis seulement ensuite on découpe en pages.
$tousProduits = $produits->page(1, 100, '', 0, '', 'prix', 'ASC')['elements'];
$parPages = [];
for ($numero = 1; $numero <= 3; $numero++) {
    $parPages = array_merge($parPages, $produits->page($numero, 4, '', 0, '', 'prix', 'ASC')['elements']);
}
verifier(array_column($parPages, 'id') === array_column($tousProduits, 'id'), 'produits : pages mises bout à bout = liste complète triée');
$tousCommandes = $commandes->page(1, 100, '', '', 0, '')['elements'];
$parPages = [];
for ($numero = 1; $numero <= 4; $numero++) {
    $parPages = array_merge($parPages, $commandes->page($numero, 5, '', '', 0, '')['elements']);
}
verifier(array_column($parPages, 'id') === array_column($tousCommandes, 'id'), 'commandes : pages mises bout à bout = liste complète');

// Filtres combinés : même résultat si on refait la même requête (URL partageable).
$combine1 = $produits->page(1, 6, 'a', 2, '', 'prix', 'DESC');
$combine2 = $produits->page(1, 6, 'a', 2, '', 'prix', 'DESC');
verifier($combine1 === $combine2 && $combine1['total'] <= $produits->page(1, 6, '', 2, '', 'nom', 'ASC')['total'], 'recherche + catégorie combinées : résultat stable et restreint');
verifier($commandes->page(1, 6, 'Soa', 'en_cours', 0, '')['total'] <= $commandes->page(1, 6, 'Soa', '', 0, '')['total'], 'recherche + statut combinés');
verifier(count($commandes->parJour(42)) === 6 && count($commandes->parJour(28)) === 4, 'données du graphique');
$caTotal = $commandes->chiffreAffaires('1900-01-01');
$caUtilisateur1 = $commandes->chiffreAffaires('1900-01-01', 1);
$caUtilisateur2 = $commandes->chiffreAffaires('1900-01-01', 2);
verifier($caTotal === $caUtilisateur1 + $caUtilisateur2, 'chiffre d’affaires payé réparti par utilisateur sans fuite entre rôles');
verifier($commandes->chiffreAffaires('2999-01-01') === 0, 'chiffre d’affaires nul pour une période sans ventes payées');

verifier($commandes->changerStatut($idCommande, 'annulee') && $produits->trouver($idStylo)['stock'] == $avant, 'annuler une commande remet le stock');
verifier(!$commandes->changerStatut($idCommande, 'payee'), 'une commande annulée ne peut plus être payée');
verifier($commandes->changerStatut(9, 'payee'), 'une commande en cours peut être payée');

// Transition répétée / concurrente : deux connexions sur la même base fichier
// tentent d'annuler la même commande. Le stock ne doit remonter qu'une fois.
$fichierTest = tempnam(sys_get_temp_dir(), 'papeterie_test_');
$pdoA = connexion_base($fichierTest);
initialiser_base($pdoA);
$pdoB = connexion_base($fichierTest);
$commandesA = new Commande($pdoA);
$commandesB = new Commande($pdoB);
$stockInitial = $pdoA->query('SELECT stock FROM produits WHERE id = 1')->fetchColumn();
$idDouble = $commandesA->creer(1, 1, [['produit_id' => 1, 'quantite' => 3]]);
$stockApres = $pdoA->query('SELECT stock FROM produits WHERE id = 1')->fetchColumn();

// B ouvre sa transition pendant que A est encore au milieu de la sienne.
$pdoA->beginTransaction();
$pdoA->exec("UPDATE commandes SET statut = 'annulee' WHERE id = $idDouble AND statut = 'en_cours'");
$pdoB->exec('PRAGMA busy_timeout = 0');
$bloque = false;
try {
    $commandesB->changerStatut($idDouble, 'annulee');
} catch (Exception $e) {
    $bloque = true; // SQLite refuse : A tient le verrou d'écriture
}
$pdoA->rollBack();
verifier($bloque, 'une transition concurrente est bloquée pendant qu’une autre est en cours');
verifier(!$pdoB->inTransaction(), 'la transition bloquée ne laisse pas de transaction ouverte');

verifier($commandesA->changerStatut($idDouble, 'annulee'), 'première annulation acceptée');
verifier(!$commandesB->changerStatut($idDouble, 'annulee'), 'deuxième annulation refusée');
verifier(!$commandesA->changerStatut($idDouble, 'payee'), 'paiement après annulation refusé');
verifier($pdoA->query('SELECT stock FROM produits WHERE id = 1')->fetchColumn() == $stockInitial && $stockApres == $stockInitial - 3, 'le stock n’est remis qu’une seule fois');
unset($pdoA, $pdoB, $commandesA, $commandesB);
@unlink($fichierTest);

$produits->supprimer($idStylo);
verifier($commandes->trouver($idCommande)['lignes'][0]['nom'] === 'Stylo bille bleu (boîte de 50)', 'un produit supprimé reste visible dans l’historique');
verifier($produits->trouverAvecCategorie($idStylo) === null, 'une fiche produit supprimée n’est plus accessible');
verifier($clients->supprimer(1) && $commandes->trouver($idCommande)['client'] === 'Librairie Soa', 'un client supprimé reste visible dans l’historique');

// ----- Sécurité : le rôle est relu dans la base -----
$utilisateurs->changerRole($test['id'], 'utilisateur');
$_SESSION['utilisateur'] = ['id' => $test['id'], 'nom' => 'Test', 'email' => 'test@example.test', 'role' => 'gestionnaire'];
$refuse = false;
try {
    exiger_roles(['gestionnaire']);
} catch (RuntimeException $e) {
    $refuse = ($e->getCode() === 403);
}
verifier($refuse, 'une page de gestionnaire est refusée même si la session garde un ancien rôle');

$utilisateurs->changerRole($test['id'], 'gestionnaire');
$_SESSION['utilisateur']['role'] = 'utilisateur';
exiger_roles(['gestionnaire']);
verifier($_SESSION['utilisateur']['role'] === 'gestionnaire', 'le rôle de la session est rechargé depuis la base');

$_SESSION = [];
$redirige = false;
try {
    exiger_connexion();
} catch (RuntimeException $e) {
    $redirige = ($e->getMessage() === 'redirection /connexion');
}
verifier($redirige, 'un visiteur est renvoyé vers la connexion');

$_SESSION = ['csrf' => 'abc'];
$_POST = ['_csrf' => 'abc'];
verifier(verifier_csrf(), 'jeton CSRF valide accepté');
$_POST = ['_csrf' => 'faux'];
verifier(!verifier_csrf(), 'jeton CSRF invalide refusé');

// Le formulaire de profil ignore tout rôle injecté dans la requête.
$utilisateurs->changerRole($test['id'], 'utilisateur');
$_SESSION = ['csrf' => 'csrf-profil', 'utilisateur' => ['id' => $test['id'], 'nom' => 'Test', 'email' => 'test@example.test', 'role' => 'utilisateur']];
$_POST = ['_csrf' => 'csrf-profil', 'nom' => 'Test Profil', 'email' => 'test@example.test', 'role' => 'administrateur'];
$controleurProfil = new ProfilController($utilisateurs);
try {
    $controleurProfil->enregistrer();
} catch (RuntimeException $e) {
    // Le contrôleur redirige après une modification réussie.
}
verifier($utilisateurs->parEmail('test@example.test')['role'] === 'utilisateur', 'un champ role injecté dans le POST du profil ne modifie pas le rôle');

$jetonUnique = nouveau_jeton_unique('test_commande');
verifier(consommer_jeton_unique('test_commande', $jetonUnique), 'jeton unique valide consommé une fois');
verifier(!consommer_jeton_unique('test_commande', $jetonUnique), 'soumission répétée avec le même jeton refusée');
verifier(!consommer_jeton_unique('autre_usage', $jetonUnique), 'jeton unique lié à son usage');

// ----- Contrôle du POST de création de commande -----
class FauxModeleCommande
{
    public $creations = 0;
    public function clients() { return []; }
    public function produitsDisponibles() { return []; }
    public function creer($clientId, $utilisateurId, $lignes) { $this->creations++; return 42; }
}
$fauxModele = new FauxModeleCommande();
$controleurCommande = new CommandeController($fauxModele);
$_SESSION = ['csrf' => 'csrf-commande', 'utilisateur' => ['id' => 1]];
$jetonCommande = nouveau_jeton_unique('creation_commande');
$_POST = ['_csrf'=>'csrf-commande', '_jeton_unique'=>$jetonCommande, 'client_id'=>'1', 'produit_id'=>['1'], 'quantite'=>['2x']];
$controleurCommande->store();
verifier($fauxModele->creations === 0, 'une quantité mal formée ne crée pas de commande');

$jetonCommande = nouveau_jeton_unique('creation_commande');
$_POST = ['_csrf'=>'csrf-commande', '_jeton_unique'=>$jetonCommande, 'client_id'=>'1', 'produit_id'=>['1'], 'quantite'=>['2']];
try { $controleurCommande->store(); } catch (RuntimeException $e) { verifier($e->getMessage() === 'redirection /commandes/42', 'une commande valide passe et redirige après création'); }
$refuseRejeu = false;
try { $controleurCommande->store(); } catch (RuntimeException $e) { $refuseRejeu = ($e->getCode() === 409); }
verifier($fauxModele->creations === 1 && $refuseRejeu, 'un POST de commande rejoué est refusé sans seconde création');

echo "Tous les tests ont réussi.\n";

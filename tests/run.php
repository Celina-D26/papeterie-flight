<?php
// Tests automatiques des modèles et de la sécurité, sur une base SQLite en mémoire.
// Lancer avec : php tests/run.php

require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/mail.php';
require __DIR__ . '/../app/journal.php';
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

verifier($commandes->changerStatut($idCommande, 'annulee', 1) && $produits->trouver($idStylo)['stock'] == $avant, 'annuler une commande remet le stock');
verifier(!$commandes->changerStatut($idCommande, 'payee', 1), 'une commande annulée ne peut plus être payée');
verifier($commandes->changerStatut(9, 'payee', 1), 'une commande en cours peut être payée');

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
    $commandesB->changerStatut($idDouble, 'annulee', 1);
} catch (Exception $e) {
    $bloque = true; // SQLite refuse : A tient le verrou d'écriture
}
$pdoA->rollBack();
verifier($bloque, 'une transition concurrente est bloquée pendant qu’une autre est en cours');
verifier(!$pdoB->inTransaction(), 'la transition bloquée ne laisse pas de transaction ouverte');

verifier($commandesA->changerStatut($idDouble, 'annulee', 1), 'première annulation acceptée');
verifier(!$commandesB->changerStatut($idDouble, 'annulee', 1), 'deuxième annulation refusée');
verifier(!$commandesA->changerStatut($idDouble, 'payee', 1), 'paiement après annulation refusé');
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
$memeResultat = false;
try { $controleurCommande->store(); } catch (RuntimeException $e) { $memeResultat = ($e->getMessage() === 'redirection /commandes/42'); }
verifier($fauxModele->creations === 1 && $memeResultat, 'un POST de commande rejoué ne crée rien et renvoie vers la commande déjà créée');
$_POST['_jeton_unique'] = 'jeton-jamais-emis';
$refuse = false;
try { $controleurCommande->store(); } catch (RuntimeException $e) { $refuse = ($e->getCode() === 409); }
verifier($fauxModele->creations === 1 && $refuse, 'un jeton inconnu ou expiré est refusé (409) sans création');

// ----- Partie 1 du niveau 3 : e-mail vérifié, mot de passe oublié, journal, historique -----
$nouveau = $utilisateurs->parEmail('test@example.test');
verifier($nouveau['email_verifie_le'] === null && $gestionnaire['email_verifie_le'] !== null, 'compte neuf non vérifié, comptes de démonstration vérifiés');

$jeton = $utilisateurs->creerJetonVerification($nouveau['id']);
verifier($pdo->query("SELECT COUNT(*) FROM verifications_email WHERE jeton_hash = '$jeton'")->fetchColumn() == 0, 'le jeton de vérification n’est pas stocké en clair');
verifier($utilisateurs->confirmerVerification('pas-un-jeton')['ok'] === false, 'un jeton mal formé est refusé');
verifier($utilisateurs->confirmerVerification($jeton)['ok'] === true && $utilisateurs->parEmail('test@example.test')['email_verifie_le'] !== null, 'le lien valide vérifie l’adresse');
verifier($utilisateurs->confirmerVerification($jeton)['ok'] === false, 'un lien de vérification ne sert qu’une fois');
$jeton = $utilisateurs->creerJetonVerification($nouveau['id']);
$pdo->exec("UPDATE verifications_email SET expire_le = '2000-01-01 00:00:00'");
verifier($utilisateurs->confirmerVerification($jeton)['ok'] === false, 'un lien de vérification expiré est refusé');

// Changement d'adresse : l'ancienne reste jusqu'à la confirmation.
verifier($utilisateurs->demanderChangementEmail($nouveau['id'], 'nouvelle@example.test') === null, 'demande de nouvelle adresse acceptée');
$jeton = $utilisateurs->creerJetonVerification($nouveau['id'], 'nouvelle@example.test');
verifier($utilisateurs->parId($nouveau['id'])['email'] === 'test@example.test', 'l’ancienne adresse est conservée avant la confirmation');
verifier($utilisateurs->confirmerVerification($jeton)['ok'] && $utilisateurs->parId($nouveau['id'])['email'] === 'nouvelle@example.test' && $utilisateurs->parId($nouveau['id'])['email_en_attente'] === null, 'la nouvelle adresse remplace l’ancienne après confirmation');
verifier($utilisateurs->demanderChangementEmail($nouveau['id'], 'gestionnaire@papeterie.test') !== null, 'une adresse déjà utilisée est refusée');

// Mot de passe oublié
$demande = $utilisateurs->creerDemandeReinitialisation('nouvelle@example.test', 900);
$code = $demande['jeton'];
verifier($pdo->query("SELECT COUNT(*) FROM reinitialisations_mot_de_passe WHERE jeton_hash = '$code'")->fetchColumn() == 0, 'le code de réinitialisation n’est pas stocké en clair');
verifier($utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code)['ok'] === true, 'un code valide est accepté');
verifier($utilisateurs->verifierJetonReinitialisation('autre@example.test', $code)['ok'] === false, 'un code ne marche pas pour une autre adresse');
verifier($utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', 'abc')['ok'] === false, 'un faux code est refusé');
$inconnu = $utilisateurs->creerDemandeReinitialisation('personne@example.test', 900);
verifier(strlen($inconnu['jeton']) === strlen($code) && $utilisateurs->verifierJetonReinitialisation('personne@example.test', $inconnu['jeton'])['ok'] === false, 'adresse inconnue : faux code de même forme, jamais valide');
verifier($utilisateurs->demandesRecentes('personne@example.test', 15) === 1, 'les demandes pour une adresse inconnue sont comptées');
$idDemande = $utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code)['id'];
verifier($utilisateurs->reinitialiserMotDePasse($idDemande, 'nouvelle@example.test', $code, 'faible') !== null, 'un mot de passe trop faible est refusé à la réinitialisation');
verifier($utilisateurs->reinitialiserMotDePasse($idDemande, 'nouvelle@example.test', $code, 'NouveauMdp2026') === null, 'la réinitialisation change le mot de passe');
verifier(password_verify('NouveauMdp2026', $utilisateurs->parEmail('nouvelle@example.test')['mot_de_passe_hash']), 'le nouveau mot de passe est bien enregistré (haché)');
verifier($utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code)['ok'] === false, 'un code de réinitialisation ne sert qu’une fois');
$code2 = $utilisateurs->creerDemandeReinitialisation('nouvelle@example.test', 900)['jeton'];
$code3 = $utilisateurs->creerDemandeReinitialisation('nouvelle@example.test', 900)['jeton'];
verifier($utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code2)['ok'] === false && $utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code3)['ok'], 'un nouveau code annule le précédent');
$pdo->exec("UPDATE reinitialisations_mot_de_passe SET expire_le = '2000-01-01 00:00:00'");
verifier($utilisateurs->verifierJetonReinitialisation('nouvelle@example.test', $code3)['ok'] === false, 'un code de réinitialisation expiré est refusé');

// Journal : écriture, nettoyage, aucune donnée sensible
$_SESSION = ['utilisateur' => ['id' => 1]];
journaliser('role_modifie', "ancien\nnouveau " . str_repeat('x', 300), 'utilisateur', 2);
journaliser('connexion_echouee', 'E-mail saisi : x@y.test', null, null, null);
$ligne = $pdo->query("SELECT * FROM journal_audit WHERE action = 'role_modifie'")->fetch();
verifier($ligne['utilisateur_id'] == 1 && $ligne['cible_id'] == 2 && mb_strlen($ligne['details']) <= 200 && strpos($ligne['details'], "\n") === false, 'le journal enregistre l’acteur, la cible et un texte nettoyé');
verifier($pdo->query("SELECT utilisateur_id FROM journal_audit WHERE action = 'connexion_echouee'")->fetchColumn() === null, 'connexion échouée : aucun utilisateur connecté');
verifier(isset(actions_journal()['connexion_echouee'], actions_journal()['statut_commande_modifie']), 'les actions journalisées ont un libellé');

// Historique des statuts et transitions
verifier(Commande::transitionAutorisee('en_cours', 'payee', 'gestionnaire') && Commande::transitionAutorisee('en_cours', 'annulee', 'gestionnaire'), 'en cours peut devenir payée ou annulée (gestionnaire)');
verifier(!Commande::transitionAutorisee('en_cours', 'payee', 'utilisateur') && !Commande::transitionAutorisee('en_cours', 'payee', 'administrateur'), 'un utilisateur ou un administrateur ne change pas le statut');
verifier(!Commande::transitionPossible('payee', 'annulee') && !Commande::transitionPossible('annulee', 'en_cours') && !Commande::transitionPossible('en_cours', 'nimporte'), 'payée et annulée sont finales, statut inconnu refusé');
$clientHisto = $pdo->query('SELECT id FROM clients WHERE supprime_le IS NULL LIMIT 1')->fetchColumn();
$produitHisto = $pdo->query('SELECT id FROM produits WHERE supprime_le IS NULL AND stock > 5 LIMIT 1')->fetchColumn();
$idHisto = $commandes->creer($clientHisto, 1, [['produit_id' => $produitHisto, 'quantite' => 1]]);
$commandes->changerStatut($idHisto, 'payee', 1);
$histo = $commandes->historique($idHisto);
verifier(count($histo) === 2 && $histo[0]['ancien_statut'] === null && $histo[0]['nouveau_statut'] === 'en_cours' && $histo[1]['ancien_statut'] === 'en_cours' && $histo[1]['nouveau_statut'] === 'payee', 'l’historique garde la création puis chaque changement, dans l’ordre');
verifier(!$commandes->changerStatut($idHisto, 'annulee', 1) && count($commandes->historique($idHisto)) === 2, 'un changement refusé n’ajoute rien à l’historique');
verifier($pdo->query('SELECT COUNT(*) FROM commandes WHERE id NOT IN (SELECT commande_id FROM historique_statuts_commande)')->fetchColumn() == 0, 'chaque commande a au moins une ligne d’historique');

// ----- Partie 2, étape 1 : corbeille et restauration -----
$clientCorbeille = $pdo->query('SELECT id FROM clients WHERE supprime_le IS NULL AND id NOT IN (SELECT client_id FROM commandes) LIMIT 1')->fetchColumn();
if (!$clientCorbeille) {
    $clients->creer(['nom' => 'Sans commande', 'telephone' => '', 'email' => '', 'adresse' => '']);
    $clientCorbeille = $pdo->query('SELECT MAX(id) FROM clients')->fetchColumn();
}
$clientAvecCommande = $pdo->query('SELECT client_id FROM commandes WHERE client_id IN (SELECT id FROM clients WHERE supprime_le IS NULL) LIMIT 1')->fetchColumn();
verifier(is_string($clients->supprimerDefinitivement($clientCorbeille)), 'un client actif ne peut pas être effacé définitivement (il faut d’abord la corbeille)');
$clients->supprimer($clientCorbeille);
verifier(in_array($clientCorbeille, array_column($clients->corbeille(), 'id')), 'un client supprimé apparaît dans la corbeille');
verifier($clients->restaurer($clientCorbeille) && $clients->trouver($clientCorbeille) !== null, 'restaurer remet le client dans la liste');
verifier(!$clients->restaurer($clientCorbeille), 'restaurer un client déjà restauré ne fait rien');
$clients->supprimer($clientCorbeille);
verifier($clients->supprimerDefinitivement($clientCorbeille) === true && $pdo->query("SELECT COUNT(*) FROM clients WHERE id = $clientCorbeille")->fetchColumn() == 0, 'un client sans commande peut être effacé pour de bon depuis la corbeille');
$nombreCommandes = $pdo->query("SELECT COUNT(*) FROM commandes WHERE client_id = $clientAvecCommande")->fetchColumn();
$clients->supprimer($clientAvecCommande);
verifier(is_string($clients->supprimerDefinitivement($clientAvecCommande)), 'un client qui a des commandes ne peut pas être effacé pour de bon');
$clients->restaurer($clientAvecCommande);
verifier($pdo->query("SELECT COUNT(*) FROM commandes WHERE client_id = $clientAvecCommande")->fetchColumn() == $nombreCommandes, 'supprimer puis restaurer un client ne touche pas à ses commandes');

$produitLie = $pdo->query('SELECT produit_id FROM lignes_commande LIMIT 1')->fetchColumn();
$produits->supprimer($produitLie);
verifier(in_array($produitLie, array_column($produits->corbeille(), 'id')) && is_string($produits->supprimerDefinitivement($produitLie)), 'un produit présent dans des commandes reste dans la corbeille');
verifier($produits->restaurer($produitLie) && $produits->trouver($produitLie) !== null, 'restaurer remet le produit au catalogue');
verifier(is_string($produits->supprimerDefinitivement($produitLie)), 'un produit actif ne peut pas être effacé définitivement');
verifier(isset(actions_journal()['client_restaure'], actions_journal()['produit_supprime_definitif']), 'les actions de la corbeille ont un libellé dans le journal');

// ----- Partie 2, étape 2 : alertes du tableau de bord -----
$retardAttendu = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'en_cours' AND julianday('now') - julianday(cree_le) > " . Commande::JOURS_RETARD)->fetchColumn();
verifier($commandes->nombreEnRetard() >= $retardAttendu - 1 && $commandes->nombreEnRetard() <= $retardAttendu, 'le nombre de commandes en retard vient de la base (statut en cours + ancienneté)');
verifier($commandes->page(1, 100, '', '', 0, '', null, true)['total'] === $commandes->nombreEnRetard(), 'la liste filtrée « en retard » a le même nombre de lignes que l’alerte');
verifier($commandes->page(1, 100, '', '', 0, '', null, true)['total'] <= $commandes->nombreEnCours(), 'une commande en retard est forcément en cours');
$recente = $commandes->creer($pdo->query('SELECT id FROM clients WHERE supprime_le IS NULL LIMIT 1')->fetchColumn(), 1, [['produit_id' => $pdo->query('SELECT id FROM produits WHERE supprime_le IS NULL AND stock > 5 LIMIT 1')->fetchColumn(), 'quantite' => 1]]);
verifier(!in_array($recente, array_column($commandes->page(1, 100, '', '', 0, '', null, true)['elements'], 'id')), 'une commande toute neuve n’est pas en retard');
$ancienne = $pdo->query("SELECT id FROM commandes WHERE statut = 'en_cours' ORDER BY id LIMIT 1")->fetchColumn();
$pdo->exec("UPDATE commandes SET cree_le = datetime('now', '-10 days') WHERE id = $ancienne");
$avantPaiement = $commandes->nombreEnRetard();
verifier(in_array($ancienne, array_column($commandes->page(1, 100, '', '', 0, '', null, true)['elements'], 'id')), 'une commande en cours vieille de 10 jours est en retard');
$commandes->changerStatut($ancienne, 'payee', 1);
verifier($commandes->nombreEnRetard() === $avantPaiement - 1, 'une commande payée n’est plus en retard');
$utilisateurSimple = $pdo->query("SELECT utilisateur_id FROM commandes GROUP BY utilisateur_id ORDER BY COUNT(*) DESC LIMIT 1")->fetchColumn();
verifier($commandes->nombreEnRetard($utilisateurSimple) <= $commandes->nombreEnRetard(), 'un utilisateur ne compte que ses propres commandes en retard');
verifier($produits->nombreStockBas() === (int) $pdo->query('SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL AND stock < ' . Produit::STOCK_BAS)->fetchColumn(), 'l’alerte de stock bas utilise le seuil de ' . Produit::STOCK_BAS . ' unités');
verifier($produits->page(1, 100, '', 0, 'bas', 'nom', 'ASC')['total'] === $produits->nombreStockBas(), 'la liste « stock bas » a le même nombre de lignes que l’alerte');

// ----- Partie 2, étape 3 : préférences de l'utilisateur -----
$prefId = $utilisateurs->parEmail('utilisateur@papeterie.test')['id'];
verifier($utilisateurs->preferences($prefId) === ['langue' => 'fr', 'notifications' => 1], 'sans ligne enregistrée : français et notifications activées');
verifier($utilisateurs->enregistrerPreferences($prefId, 'en', false) === true, 'enregistrer une préférence valide');
verifier($utilisateurs->preferences($prefId) === ['langue' => 'en', 'notifications' => 0], 'les préférences sont relues depuis la base');
verifier($utilisateurs->enregistrerPreferences($prefId, 'en', true) && $pdo->query("SELECT COUNT(*) FROM preferences_utilisateur WHERE utilisateur_id = $prefId")->fetchColumn() == 1, 'enregistrer deux fois met à jour la même ligne');
verifier($utilisateurs->enregistrerPreferences($prefId, 'xx', true) === false && $utilisateurs->preferences($prefId)['langue'] === 'en', 'une langue inconnue est refusée sans rien changer');
verifier($utilisateurs->enregistrerPreferences($prefId, "fr'; DROP TABLE utilisateurs;--", true) === false, 'une langue piégée est refusée');

$_SESSION = ['utilisateur' => ['langue' => 'fr']];
verifier(t('menu.clients') === 'Clients' && t('menu.deconnexion') === 'Déconnexion', 'textes français');
$_SESSION = ['utilisateur' => ['langue' => 'en']];
verifier(t('menu.deconnexion') === 'Log out' && t('accueil.ce_mois', ['n' => 3]) === '+3 this month', 'textes anglais avec valeur insérée');
verifier(t('menu.deconnexion', [], 'fr') === 'Déconnexion' && libelle_statut('payee', 'fr') === 'Payée' && libelle_statut('payee') === 'Paid', 'langue forcée et statuts traduits');
verifier(t('cle.inexistante') === 'cle.inexistante', 'une clé inconnue s’affiche telle quelle (jamais d’erreur)');
$_SESSION = ['utilisateur' => ['langue' => 'zz']];
verifier(langue_courante() === 'fr', 'langue inconnue en session : retour au français');
$manquantes = array_diff_key(require __DIR__ . '/../app/lang/fr.php', require __DIR__ . '/../app/lang/en.php');
verifier($manquantes === [], 'chaque texte français a sa traduction anglaise' . ($manquantes ? ' (manque : ' . implode(', ', array_keys($manquantes)) . ')' : ''));
$_SESSION = [];

// ----- Partie 2, étape 4 : perte de connexion et réessai sans doublon -----
$_SESSION = [];
$premier = nouveau_jeton_unique('creation_client');
$_POST = ['_jeton_unique' => $premier];
verifier(exiger_premier_envoi('creation_client') === true, 'premier envoi d’un formulaire : accepté');
memoriser_resultat_jeton('creation_client', $premier, '/clients/77');
$rejeu = null;
try { exiger_premier_envoi('creation_client'); } catch (RuntimeException $e) { $rejeu = $e->getMessage(); }
verifier($rejeu === 'redirection /clients/77', 'réessai du même formulaire : renvoi vers la fiche déjà créée, sans nouvelle création');
$_POST = ['_jeton_unique' => 'jeton-invente'];
$refus = null;
try { exiger_premier_envoi('creation_client'); } catch (RuntimeException $e) { $refus = $e->getCode(); }
verifier($refus === 409, 'jeton inconnu : refusé (409)');
$_POST = ['_jeton_unique' => $premier];
$refus = null;
try { exiger_premier_envoi('creation_produit'); } catch (RuntimeException $e) { $refus = $e->getCode(); }
verifier($refus === 409, 'un jeton émis pour les clients ne sert pas pour les produits');
for ($i = 0; $i < 30; $i++) { memoriser_resultat_jeton('creation_client', 'j' . $i, '/clients/' . $i); }
verifier(count($_SESSION['resultats_jetons']['creation_client']) <= 20, 'la mémoire des résultats est limitée à 20 entrées');
$_POST = []; $_SESSION = [];

// ----- Partie 2, étape 5 : base recréée de zéro -----
$fichierNeuf = tempnam(sys_get_temp_dir(), 'papeterie_neuf_');
$pdoNeuf = connexion_base($fichierNeuf);
initialiser_base($pdoNeuf);
initialiser_base($pdoNeuf); // deuxième démarrage : ne doit rien casser ni dupliquer
$tablesAttendues = ['categories', 'clients', 'commandes', 'historique_statuts_commande', 'journal_audit', 'lignes_commande', 'preferences_utilisateur', 'produits', 'reinitialisations_mot_de_passe', 'utilisateurs', 'verifications_email'];
$tablesNeuves = $pdoNeuf->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
verifier($tablesNeuves === $tablesAttendues, 'la base neuve contient exactement les 11 tables attendues');
verifier($pdoNeuf->query('PRAGMA integrity_check')->fetchColumn() === 'ok' && $pdoNeuf->query('PRAGMA foreign_key_check')->fetchAll() === [], 'base neuve : intégrité et clés étrangères corrects');
verifier($pdoNeuf->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn() == 3 && $pdoNeuf->query('SELECT COUNT(*) FROM utilisateurs WHERE email_verifie_le IS NULL')->fetchColumn() == 0, 'base neuve : 3 comptes de démonstration, tous vérifiés, sans doublon au 2e démarrage');
verifier($pdoNeuf->query('SELECT COUNT(*) FROM commandes WHERE id NOT IN (SELECT commande_id FROM historique_statuts_commande)')->fetchColumn() == 0, 'base neuve : chaque commande de démonstration a son historique');

// La base committée (database/papeterie.sqlite) a les mêmes colonnes que la base neuve : pas de dérive.
$pdoCommitee = new PDO('sqlite:' . __DIR__ . '/../database/papeterie.sqlite');
$ecarts = [];
foreach ($tablesAttendues as $table) {
    $neuve = array_column($pdoNeuf->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC), 'name');
    $commitee = array_column($pdoCommitee->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC), 'name');
    sort($neuve); sort($commitee);
    if ($neuve !== $commitee) { $ecarts[] = $table; }
}
verifier($ecarts === [], 'la base committée a les mêmes colonnes que la base recréée' . ($ecarts ? ' (écart : ' . implode(', ', $ecarts) . ')' : ''));
unset($pdoNeuf, $pdoCommitee);
@unlink($fichierNeuf);

echo "Tous les tests ont réussi.\n";

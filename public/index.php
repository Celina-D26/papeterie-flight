<?php
declare(strict_types=1);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/middlewares/securite.php';
require __DIR__ . '/../app/models/Client.php';
require __DIR__ . '/../app/models/Utilisateur.php';
require __DIR__ . '/../app/controllers/AccueilController.php';
require __DIR__ . '/../app/controllers/ClientController.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/ProfilController.php';
require __DIR__ . '/../app/controllers/CatalogueController.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
$pdo = connexion_base();
initialiser_base($pdo);
$accueil = new AccueilController($pdo);
$clients = new ClientController(new Client($pdo));
$auth = new AuthController(new Utilisateur($pdo));
$profil = new ProfilController(new Utilisateur($pdo));
$catalogue = new CatalogueController($pdo);

Flight::route('GET /', [$accueil, 'index']);
Flight::route('GET /inscription', [$auth, 'inscription']);
Flight::route('POST /inscription', [$auth, 'traiterInscription']);
Flight::route('GET /connexion', [$auth, 'connexion']);
Flight::route('POST /connexion', [$auth, 'traiterConnexion']);
Flight::route('POST /deconnexion', [$auth, 'deconnexion']);

// Les utilisateurs et gestionnaires peuvent gérer les fiches; seul le gestionnaire supprime.
Flight::route('GET /clients', function () use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->index(); });
Flight::route('GET /clients/nouveau', function () use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->create(); });
Flight::route('POST /clients', function () use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->store(); });
Flight::route('GET /clients/@id/modifier', function ($id) use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->edit((int) $id); });
Flight::route('POST /clients/@id/modifier', function ($id) use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->update((int) $id); });
Flight::route('POST /clients/@id/supprimer', function ($id) use ($clients) { exiger_roles(['gestionnaire']); $clients->delete((int) $id); });
Flight::route('GET /clients/@id', function ($id) use ($clients) { exiger_roles(['utilisateur', 'gestionnaire']); $clients->show((int) $id); });

Flight::route('GET /profil', function () use ($profil) { exiger_connexion(); $profil->index(); });
Flight::route('POST /profil', function () use ($profil) { exiger_connexion(); $profil->enregistrer(); });
Flight::route('GET /produits', function () use ($catalogue) { exiger_roles(['utilisateur', 'gestionnaire']); $catalogue->produits(); });
Flight::route('GET /commandes', function () use ($catalogue) { exiger_roles(['utilisateur', 'gestionnaire']); $catalogue->commandes(); });

Flight::map('notFound', function () { http_response_code(404); Flight::render('404.php'); });
Flight::start();

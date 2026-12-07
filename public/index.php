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

Flight::set('flight.views.path', __DIR__ . '/../app/views');
$pdo = connexion_base();
initialiser_base($pdo);
$accueil = new AccueilController($pdo);
$clients = new ClientController(new Client($pdo));
$auth = new AuthController(new Utilisateur($pdo));
$profil = new ProfilController(new Utilisateur($pdo));

Flight::route('GET /', [$accueil, 'index']);
Flight::route('GET /inscription', [$auth, 'inscription']);
Flight::route('POST /inscription', [$auth, 'traiterInscription']);
Flight::route('GET /connexion', [$auth, 'connexion']);
Flight::route('POST /connexion', [$auth, 'traiterConnexion']);
Flight::route('POST /deconnexion', [$auth, 'deconnexion']);
Flight::route('GET /clients', function () use ($clients) { exiger_roles(['utilisateur','gestionnaire']); $clients->index(); });
Flight::route('GET /profil', function () use ($profil) { exiger_connexion(); $profil->index(); });
Flight::route('POST /profil', function () use ($profil) { exiger_connexion(); $profil->enregistrer(); });
Flight::map('notFound', function () { http_response_code(404); Flight::render('404.php'); });

Flight::start();

<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/models/Client.php';
require __DIR__ . '/../app/controllers/AccueilController.php';
require __DIR__ . '/../app/controllers/ClientController.php';
require __DIR__ . '/../app/controllers/CatalogueController.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$pdo = connexion_base();
initialiser_base($pdo);

$accueil = new AccueilController();
$clients = new ClientController(new Client($pdo));
$catalogue = new CatalogueController($pdo);

Flight::route('GET /', [$accueil, 'index']);
Flight::route('GET /clients', [$clients, 'index']);
Flight::route('GET /clients/nouveau', [$clients, 'create']);
Flight::route('POST /clients', [$clients, 'store']);
Flight::route('GET /clients/@id/modifier', [$clients, 'edit']);
Flight::route('POST /clients/@id/modifier', [$clients, 'update']);
Flight::route('POST /clients/@id/supprimer', [$clients, 'delete']);
Flight::route('GET /clients/@id', [$clients, 'show']);
Flight::route('GET /produits', [$catalogue, 'produits']);
Flight::route('GET /commandes', [$catalogue, 'commandes']);

Flight::start();

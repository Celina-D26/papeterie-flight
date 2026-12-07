<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/database.php';
require __DIR__ . '/../app/models/Client.php';
require __DIR__ . '/../app/controllers/AccueilController.php';
require __DIR__ . '/../app/controllers/ClientController.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$pdo = connexion_base();
initialiser_base($pdo);

$accueil = new AccueilController();
$clients = new ClientController(new Client($pdo));

Flight::route('GET /', [$accueil, 'index']);
Flight::route('GET /clients', [$clients, 'index']);

Flight::start();

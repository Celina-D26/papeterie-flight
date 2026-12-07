<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('/', function () {
    echo 'Hello Papeterie !';
});

Flight::start();
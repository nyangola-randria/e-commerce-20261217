<?php
// public/index.php : point d'entrée unique
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

ini_set('display_errors', 1);

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render('home', [], 'contenu');
Flight::render('layout', ['titre' => 'Accueil']);

// mode debug pour voir erreurs
Flight::set('flight.debug',true);
Flight::set('flight.log_errors',true);

Flight::start();
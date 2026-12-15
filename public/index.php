<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';

Flight::set('flight.debug', true);
Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../data/shop.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

Flight::route('GET /', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();

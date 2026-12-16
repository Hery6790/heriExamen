<?php
require __DIR__ . '/../vendor/autoload.php';

// Connexion SQLite partagée
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/app.sqlite'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');
});

session_start();
Flight::set('flight.views.path', __DIR__ . '/../app/views');


Flight::before('start', function () {
    $path = parse_url(Flight::request()->url, PHP_URL_PATH) ?? '/';

    // Laisser passer /liste (et /login si vous gardez la route)
    if ($path === '/liste' || $path === '/login') {
        return;
    }

    // Rediriger vers /liste tout de suite (ex: depuis '/')
    Flight::redirect('/liste');
    return;
});

// Liste sur /
Flight::route('GET /liste', function () {
    $interventions = Flight::db()->query('SELECT
        i.idIntervention,
        i.hectaresTravailles,
        i.dateDebut,
        i.dateFin,
        i.recette AS  montantRecette,
        i.gasoil AS montantGasoil,
        (i.recette - i.gasoil) AS benefice
        FROM interventions i
        LEFT JOIN tracteur t ON t.idTracteur = i.idTracteur
        LEFT JOIN chauffeur c ON c.idChauffeur = i.idChauffeur
        ORDER BY i.idIntervention ASC')->fetchAll();

    Flight::render('liste', ['interventions' => $interventions]);
});

Flight::start();
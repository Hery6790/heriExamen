<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('POST /liste',  [AuthController::class, 'liste']);

Flight::route('GET /ajouter', function(){
    Flight::render('ajouter');
});

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
}, [new AuthMiddleware()]);

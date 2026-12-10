<?php
use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\SiteAccountController;
use App\Controllers\SportController;
use App\Middleware\AuthMiddleware;

// Middleware de sécurité activé sur l'ensemble de l'application
Flight::before('start', [AuthMiddleware::class, 'verifierAcces']);

// Enregistrement des routes de l'application
Flight::route('GET /', function() {
    Flight::view()->render('public/accueil', [
        'role' => $_SESSION['user_role'] ?? 'visiteur',
    ]);
});

Flight::route('GET|POST /connexion', [new AuthController(), 'login']);
Flight::route('GET /deconnexion', [new AuthController(), 'logout']);
Flight::route('GET /espace', [new SportController(), 'espace']);

Flight::route('GET /admin', function() {
    Flight::view()->render('admin/dashboard', [
        'role' => $_SESSION['user_role'] ?? 'visiteur',
        'email' => $_SESSION['user_email'] ?? '',
    ]);
});


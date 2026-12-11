<?php
// public/index.php

require_once __DIR__ . '/../vendor/autoload.php';

// 1. CONFIGURATION ET PROTECTION DE LA BASE SQLITE3
// Vous gérez vous-même l'importation de votre schéma dans db.sqlite
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../config/db.sqlite'], function(PDO $db): void {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    // Activation obligatoire des contraintes de clés étrangères (Cascades)
    $db->exec('PRAGMA foreign_keys = ON');
});

// 2. CONFIGURATION DE L'ESPACE DES VUES (Protection contre l'exposition de fichiers)
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.views.restrict_to_path', true);

// 3. ENREGISTREMENT DU MIDDLEWARE GLOBAL DE SÉCURITÉ
// Il intercepte chaque requête avant les routes pour appliquer vos droits
Flight::before('start', [ 'App\Middleware\AuthMiddleware', 'verifierAcces' ]);

// 4. CHARGEMENT DES ROUTES ET DÉMARRAGE
require_once __DIR__ . '/../app/routes.php';
Flight::start();

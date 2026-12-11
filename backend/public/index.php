<?php
// backend/public/index.php

require_once __DIR__ . '/../vendor/autoload.php';

// 1. CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES SQLITE3
Flight::register('db', 'PDO', array('sqlite:' . __DIR__ . '/../app/config/db.sqlite'), function($db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    // Activer le support strict des clés étrangères ON DELETE CASCADE sous SQLite3
    $db->exec('PRAGMA foreign_keys = ON;');
});

// 2. DÉFINITION DES ROUTES DE L'APPLICATION (MVC)
Flight::route('GET /appointments/new', [ 'AppointmentController', 'showForm' ]);
Flight::route('POST /appointments/new', [ 'AppointmentController', 'submitForm' ]);

// 3. DÉMARRAGE DU FRAMEWORK FLIGHT PHP
Flight::start();

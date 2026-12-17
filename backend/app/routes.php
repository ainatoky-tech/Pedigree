<?php
// app/routes.php

// ============================================================================
// 1. ACCÈS PUBLIC (RÔLE VISITEUR)
// ============================================================================
Flight::route('GET /login', [ 'App\controllers\AuthController', 'showLoginForm' ]);
Flight::route('POST /login', [ 'App\controllers\AuthController', 'processLogin' ]);
Flight::route('GET /logout', [ 'App\controllers\AuthController', 'executeLogout' ]);

// ============================================================================
// 2. ESPACE CLIENT
// ============================================================================
Flight::route('GET /client/consultations', [ 'App\controllers\ClientController', 'consultations' ]);

// ============================================================================
// 3. ESPACE PERSONNEL UTILISATEUR
// ============================================================================
Flight::route('GET /utilisateur/consultations', [ 'App\controllers\UtilisateurController', 'consultations' ]);

// ============================================================================
// 4. ACCÈS EMPLOYÉ (RÔLE UTILISATEUR)
// ============================================================================
Flight::route('GET /appointments/new', [ 'App\controllers\AppointmentController', 'showForm' ]);
Flight::route('POST /appointments/new', [ 'App\controllers\AppointmentController', 'submitForm' ]);

// ============================================================================
// 5. ACCÈS RESPONSABLE (RÔLE GESTIONNAIRE) ➔ CORRIGÉ EN /gestion
// ============================================================================
// Tableau de bord principal avec filtrage et recherche par mot-clé
Flight::route('GET /gestion/dashboard', [ 'App\controllers\GestionnaireController', 'index' ]);

// Page listant spécifiquement les consultations reportées
Flight::route('GET /gestion/reportes', [ 'App\controllers\GestionnaireController', 'viewReportedPage' ]);
Flight::route('GET /gestion/corbeille', [ 'App\controllers\GestionnaireController', 'viewTrash' ]);

// Fiche détaillée d'un rendez-vous avec historique des reports multiples
Flight::route('GET /gestion/appointment/details/@id', [ 'App\controllers\GestionnaireController', 'showDetails' ]);
Flight::route('POST /gestion/appointment/report/@id', [ 'App\controllers\GestionnaireController', 'report' ]);
Flight::route('POST /gestion/appointment/cancel/@id', [ 'App\controllers\GestionnaireController', 'cancel' ]);
Flight::route('POST /gestion/appointment/complete/@id', [ 'App\controllers\GestionnaireController', 'complete' ]);

// Archivage groupé en corbeille des consultations terminées et repoussées
Flight::route('POST /gestion/bulk-trash', [ 'App\controllers\GestionnaireController', 'bulkTrash' ]);

// Actions de restauration et de suppression définitive sur la corbeille
Flight::route('POST /gestion/appointment/restore/@id', [ 'App\controllers\GestionnaireController', 'restore' ]);
Flight::route('POST /gestion/appointment/delete-permanently/@id', [ 'App\controllers\GestionnaireController', 'hardDelete' ]);

// ============================================================================
// 6. ACCÈS RESPONSABLE COMPTES (RÔLE ADMINISTRATEUR)
// ============================================================================
Flight::route('GET /admin/staff', [ 'App\controllers\AdminController', 'listStaff' ]);
Flight::route('GET /admin/staff/new', [ 'App\controllers\AdminController', 'newStaff' ]);
Flight::route('POST /admin/staff/new', [ 'App\controllers\AdminController', 'createStaff' ]);
Flight::route('GET /admin/staff/details/@id', [ 'App\controllers\AdminController', 'showStaffDetails' ]);
Flight::route('POST /admin/staff/promote/@id', [ 'App\controllers\AdminController', 'promote' ]);
Flight::route('POST /admin/staff/trash/@id', [ 'App\controllers\AdminController', 'trash' ]);
Flight::route('POST /admin/staff/restore/@id', [ 'App\controllers\AdminController', 'restore' ]);
Flight::route('POST /admin/staff/delete-permanently/@id', [ 'App\controllers\AdminController', 'deletePermanently' ]);


// --- GROUPE API VERSION 1 (Dépréciée avec en-têtes HTTP) ---
Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [ 'App\controllers\GestionnaireController', 'index' ]);
    Flight::route('GET /commandes/@id',  [ 'App\controllers\GestionnaireController', 'showDetails' ]);
    Flight::route('POST /commandes',     [ 'App\controllers\AppointmentController', 'submitForm' ]);
    Flight::route('PUT /commandes/@id',  [ 'App\controllers\GestionnaireController', 'report' ]);
    Flight::route('DELETE /commandes/@id', [ 'App\controllers\GestionnaireController', 'hardDelete' ]);
}, [ new \App\api\DeprecationMiddleware() ]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',      [ 'App\controllers\GestionnaireController', 'index' ]);
    Flight::route('GET /commandes/@id',  [ 'App\controllers\GestionnaireController', 'showDetails' ]);
    Flight::route('POST /commandes',     [ 'App\controllers\AppointmentController', 'submitForm' ]);
    Flight::route('PUT /commandes/@id',  [ 'App\controllers\GestionnaireController', 'report' ]);
    Flight::route('DELETE /commandes/@id', [ 'App\controllers\GestionnaireController', 'hardDelete' ]);
});
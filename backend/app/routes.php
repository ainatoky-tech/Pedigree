<?php
// app/routes.php

// ============================================================================
// 1. ACCÈS PUBLIC (RÔLE VISITEUR)
// ============================================================================
// Affichage et traitement du formulaire d'authentification
Flight::route('GET /login', [ 'App\controllers\AuthController', 'showLoginForm' ]);
Flight::route('POST /login', [ 'App\controllers\AuthController', 'processLogin' ]);
Flight::route('GET /logout', [ 'App\controllers\AuthController', 'executeLogout' ]);

// ============================================================================
// 2. ACCÈS EMPLOYÉ (RÔLE UTILISATEUR)
// ============================================================================
// Saisie des rendez-vous et des consultations
Flight::route('GET /appointments/new', [ 'App\controllers\AppointmentController', 'showForm' ]);
Flight::route('POST /appointments/new', [ 'App\controllers\AppointmentController', 'submitForm' ]);

// ============================================================================
// 3. ACCÈS RESPONSABLE (RÔLE GESTIONNAIRE)
// ============================================================================
// Tableau de bord principal avec filtrage et recherche par mot-clé
Flight::route('GET /gestionnaire/dashboard', [ 'App\controllers\GestionnaireController', 'index' ]);

// Page listant spécifiquement les consultations reportées
Flight::route('GET /gestionnaire/reportes', [ 'App\controllers\GestionnaireController', 'viewReportedPage' ]);

// Fiche détaillée d'un rendez-vous avec historique des reports multiples
Flight::route('GET /gestionnaire/appointment/details/@id', [ 'App\controllers\GestionnaireController', 'showDetails' ]);

// Archivage groupé en corbeille des consultations terminées et repoussées
Flight::route('POST /gestionnaire/bulk-trash', [ 'App\controllers\GestionnaireController', 'bulkTrash' ]);

// Actions de restauration et de suppression définitive sur la corbeille des consultations
Flight::route('POST /gestionnaire/appointment/restore/@id', [ 'App\controllers\GestionnaireController', 'restore' ]);
Flight::route('POST /gestionnaire/appointment/delete-permanently/@id', [ 'App\controllers\GestionnaireController', 'hardDelete' ]);

// ============================================================================
// 4. ACCÈS RESPONSABLE COMPTES (RÔLE ADMINISTRATEUR)
// ============================================================================
// Liste du personnel avec filtre de discernement Employé / Gestionnaire
Flight::route('GET /admin/staff', [ 'App\controllers\AdminController', 'listStaff' ]);

// Changement de rôle (Promotion au cran supérieur réservée aux employés uniquement)
Flight::route('POST /admin/staff/promote/@id', [ 'App\controllers\AdminController', 'promote' ]);

// Mise en corbeille d'un utilisateur (Suppression logique avec deleted_at)
Flight::route('POST /admin/staff/trash/@id', [ 'App\controllers\AdminController', 'trash' ]);

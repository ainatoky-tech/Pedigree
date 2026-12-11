<?php

namespace App\controllers;

use Flight;
use App\services\GestionnaireService;
use Exception;

class GestionnaireController {
    private static function getService(): GestionnaireService {
        return new GestionnaireService();
    }

    // GET /gestionnaire/dashboard (Tableau de bord filtré)
    public static function index() {
        $req = Flight::request()->query;
        
        $consultations = self::getService()->getConsultations(
            $req->id_medecin ? (int)$req->id_medecin : null,
            $req->id_statut ? (int)$req->id_statut : null,
            $req->cabinet ? trim($req->cabinet) : null,
            $req->date_debut ? trim($req->date_debut) : null,
            $req->date_fin ? trim($req->date_fin) : null,
            $req->search_medecin ? trim($req->search_medecin) : null,
            $req->search_client ? trim($req->search_client) : null,
            false, // Uniquement hors de la corbeille
            false  // Pas de filtre exclusif sur les reports
        );

        Flight::render('dashboard', [
            'consultations' => $consultations,
            'filtres' => $req
        ]);
    }

    // GET /gestionnaire/reportes (Page des consultations reportées)
    public static function viewReportedPage() {
        $req = Flight::request()->query;
        
        $consultations = self::getService()->getConsultations(
            $req->id_medecin ? (int)$req->id_medecin : null,
            $req->id_statut ? (int)$req->id_statut : null,
            $req->cabinet ? trim($req->cabinet) : null,
            $req->date_debut ? trim($req->date_debut) : null,
            $req->date_fin ? trim($req->date_fin) : null,
            $req->search_medecin ? trim($req->search_medecin) : null,
            $req->search_client ? trim($req->search_client) : null,
            false,
            true // Filtre d'activation : Uniquement les consultations reportées
        );

        Flight::render('reported_appointments', [
            'consultations' => $consultations,
            'filtres' => $req
        ]);
    }

    // GET /gestionnaire/appointment/details/@id
    public static function showDetails($id) {
        $details = self::getService()->getDetails((int)$id);
        
        if (!$details) {
            Flight::halt(404, "Rendez-vous introuvable.");
            return;
        }

        Flight::render('appointment_details', [
            'rdv' => $details['rendez_vous'],
            'reports' => $details['reports']
        ]);
    }

    // POST /gestionnaire/bulk-trash
    public static function bulkTrash() {
        self::getService()->archiveTerminatedAndReported();
        Flight::redirect('/gestionnaire/dashboard?success=Archivage+réussi');
    }

    // POST /gestionnaire/appointment/restore/@id
    public static function restore($id) {
        self::getService()->executeRestore((int)$id);
        Flight::redirect('/gestionnaire/dashboard');
    }

    // POST /gestionnaire/appointment/delete-permanently/@id
    public static function hardDelete($id) {
        self::getService()->executeHardDelete((int)$id);
        Flight::redirect('/gestionnaire/dashboard');
    }
}

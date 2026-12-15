<?php

namespace App\controllers;

use Flight;
use App\services\GestionnaireService;
use App\models\Medecin;
use App\models\StatutRendezVous;
use Exception;

class GestionnaireController {
    private static function getService(): GestionnaireService {
        return new GestionnaireService();
    }

    // GET /gestion/dashboard (Tableau de bord filtré)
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

        Flight::render('gestionnaire/dashboard', [
            'consultations' => $consultations,
            'filtres' => $req,
            'medecins' => Medecin::getAllWithDetails(),
            'statuts' => StatutRendezVous::getAll(),
            'error' => $req->error ?? null,
            'success' => $req->success ?? null
        ]);
    }

    // GET /gestion/reportes (Page des consultations reportées)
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

        Flight::render('gestionnaire/reported_appointments', [
            'consultations' => $consultations,
            'filtres' => $req,
            'medecins' => Medecin::getAllWithDetails(),
            'statuts' => StatutRendezVous::getAll()
        ]);
    }

    // GET /gestion/corbeille
    public static function viewTrash() {
        $req = Flight::request()->query;

        $consultations = self::getService()->getConsultations(
            $req->id_medecin ? (int)$req->id_medecin : null,
            $req->id_statut ? (int)$req->id_statut : null,
            $req->cabinet ? trim($req->cabinet) : null,
            $req->date_debut ? trim($req->date_debut) : null,
            $req->date_fin ? trim($req->date_fin) : null,
            $req->search_medecin ? trim($req->search_medecin) : null,
            $req->search_client ? trim($req->search_client) : null,
            true,
            false
        );

        Flight::render('gestionnaire/trash', [
            'consultations' => $consultations,
            'filtres' => $req,
            'medecins' => Medecin::getAllWithDetails(),
            'statuts' => StatutRendezVous::getAll(),
            'error' => $req->error ?? null,
            'success' => $req->success ?? null
        ]);
    }

    // GET /gestion/appointment/details/@id
    public static function showDetails($id) {
        $details = self::getService()->getDetails((int)$id);
        
        if (!$details) {
            Flight::halt(404, "Rendez-vous introuvable.");
            return;
        }

        Flight::render('gestionnaire/details', [
            'rdv' => $details['rendez_vous'], // Extrait l'objet de consultation pour la vue
            'reports' => $details['reports'], // Extrait l'historique de reports
            'journal' => $details['journal'],
            'error' => Flight::request()->query->error ?? null,
            'success' => Flight::request()->query->success ?? null
        ]);
    }

    // POST /gestion/appointment/report/@id
    public static function report($id) {
        $req = Flight::request()->data;
        try {
            self::getService()->reportConsultation((int)$id, trim((string)($req->datetime_prevue ?? '')));
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été reporté."));
        } catch (Exception $e) {
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?error=' . urlencode($e->getMessage()));
        }
    }

    // POST /gestion/appointment/cancel/@id
    public static function cancel($id) {
        try {
            self::getService()->cancelAppointment((int)$id);
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été annulé."));
        } catch (Exception $e) {
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?error=' . urlencode($e->getMessage()));
        }
    }

    // POST /gestion/appointment/complete/@id
    public static function complete($id) {
        try {
            self::getService()->completeAppointment((int)$id);
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été marqué comme terminé."));
        } catch (Exception $e) {
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?error=' . urlencode($e->getMessage()));
        }
    }

    // POST /gestion/bulk-trash
    public static function bulkTrash() {
        self::getService()->archiveTerminatedAndReported();
        Flight::redirect('/gestion/dashboard?success=Archivage+réussi');
    }

    // POST /gestion/appointment/restore/@id
    public static function restore($id) {
        if (self::getService()->executeRestore((int)$id)) {
            Flight::redirect('/gestion/corbeille?success=' . urlencode("Le rendez-vous a été restauré."));
            return;
        }
        Flight::redirect('/gestion/corbeille?error=' . urlencode("Le rendez-vous est introuvable dans la corbeille."));
    }

    // POST /gestion/appointment/delete-permanently/@id
    public static function hardDelete($id) {
        if (self::getService()->executeHardDelete((int)$id)) {
            Flight::redirect('/gestion/corbeille?success=' . urlencode("Le rendez-vous a été supprimé définitivement."));
            return;
        }
        Flight::redirect('/gestion/corbeille?error=' . urlencode("Le rendez-vous est introuvable dans la corbeille."));
    }
}

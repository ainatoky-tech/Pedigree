<?php

namespace App\controllers;

use App\api\Reponse;
use App\api\v1\CommandePresenterV1;
use App\api\v2\CommandePresenterV2;
use Flight;
use App\services\GestionnaireService;
use App\models\Medecin;
use App\models\StatutRendezVous;
use Exception;

class GestionnaireController {
    private static function getService(): GestionnaireService {
        return new GestionnaireService();
    }

    // GET /gestion/dashboard | GET /api/v1/commandes | GET /api/v2/commandes
    public static function index() {
        $req = Flight::request()->query;
        $url = Flight::request()->url;
        
        // Paramètres de pagination pour la V2
        $page = max(1, (int)($req['page'] ?? 1));
        $limite = min(100, (int)($req['limite'] ?? 10));
        $decalage = ($page - 1) * $limite;
        
        // Filtre par statut textuel (?statut=Planifié) si appelé depuis l'API
        $statutId = $req->id_statut ? (int)$req->id_statut : null;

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
        /**
         * ici retour en version json du truc là 
         */
        // Filtrage supplémentaire par libellé de statut si paramètre ?statut=... fourni
        if (!empty($req['statut'])) {
            $statutRecherche = strtolower(trim($req['statut']));
            $consultations = array_values(array_filter($consultations, function($c) use ($statutRecherche) {
                return strtolower($c->statut_libelle ?? '') === $statutRecherche;
            }));
        }

        // --- AIGUILLAGE API V2 ---
        if (str_starts_with($url, '/api/v2')) {
            $total = count($consultations);
            $sliced = array_slice($consultations, $decalage, $limite);
            $data = array_map(fn($item) => CommandePresenterV2::presenter((array)$item), $sliced);

            Reponse::ok([
                'data' => $data,
                'meta' => [
                    'page'   => $page,
                    'limite' => $limite,
                    'total'  => $total
                ]
            ]);
            return;
        }

        // --- AIGUILLAGE API V1 ---
        if (str_starts_with($url, '/api/v1')) {
            $data = array_map(fn($item) => CommandePresenterV1::presenter((array)$item), $consultations);
            Reponse::ok($data);
            return;
        }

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

    // GET /gestion/appointment/details/@id GET /api/v1/commandes/@id | GET /api/v2/commandes/@id
    public static function showDetails($id) {
        $details = self::getService()->getDetails((int)$id);
        $url = Flight::request()->url;
        
        if (!$details) {
            if (str_starts_with($url, '/api')) {
                Reponse::erreur("Ressource introuvable", 404);
            } else {
                Flight::halt(404, "Rendez-vous introuvable.");
            }
            return;
        }

        if (str_starts_with($url, '/api/v2')) {
            Reponse::ok(CommandePresenterV2::presenter((array)$details['rendez_vous']));
            return;
        }
        if (str_starts_with($url, '/api/v1')) {
            Reponse::ok(CommandePresenterV1::presenter((array)$details['rendez_vous']));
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
    /*public static function report($id) {
        $req = Flight::request()->data;
        try {
            self::getService()->reportConsultation((int)$id, trim((string)($req->datetime_prevue ?? '')));
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été reporté."));
        } catch (Exception $e) {
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?error=' . urlencode($e->getMessage()));
        }
    }*/

    // PUT /api/v1/commandes/@id | PUT /api/v2/commandes/@id
    public static function updateApi($id) {
        $url = Flight::request()->url;
        $details = self::getService()->getDetails((int)$id);

        if (!$details) {
            \App\api\Reponse::erreur("Ressource introuvable", 404);
            return;
        }

        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data) || empty($data['datetime_prevue'])) {
            if (str_starts_with($url, '/api/v2')) {
                \App\api\Reponse::erreurV2('VALIDATION', 'Données invalides', ['datetime_prevue' => 'obligatoire'], 400);
            } else {
                \App\api\Reponse::erreur('datetime_prevue : obligatoire', 400);
            }
            return;
        }

        try {
            self::getService()->reportConsultation((int)$id, trim($data['datetime_prevue']));
            $updated = self::getService()->getDetails((int)$id);
            
            $presenter = str_starts_with($url, '/api/v2') 
                ? \App\api\v2\CommandePresenterV2::presenter((array)$updated['rendez_vous'])
                : \App\api\v1\CommandePresenterV1::presenter((array)$updated['rendez_vous']);

            \App\api\Reponse::ok($presenter, 200);
        } catch (Exception $e) {
            \App\api\Reponse::erreur($e->getMessage(), 400);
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
    /*public static function hardDelete($id) {
        if (self::getService()->executeHardDelete((int)$id)) {
            Flight::redirect('/gestion/corbeille?success=' . urlencode("Le rendez-vous a été supprimé définitivement."));
            return;
        }
        Flight::redirect('/gestion/corbeille?error=' . urlencode("Le rendez-vous est introuvable dans la corbeille."));
    }*/
    // DELETE /api/v1/commandes/@id | DELETE /api/v2/commandes/@id
    public static function deleteApi($id) {
        $details = self::getService()->getDetails((int)$id);
        if (!$details) {
            \App\api\Reponse::erreur("Ressource introuvable", 404);
            return;
        }

        // Suppression directe en base (bypass corbeille pour valider le 204 REST)
        $db = Flight::db();
        $stmt = $db->prepare("DELETE FROM rendez_vous WHERE id_rendez_vous = :id");
        $stmt->execute([':id' => (int)$id]);

        // Code 204 No Content : aucun corps JSON renvoyé
        Flight::response()->status(204)->send();
    }
}

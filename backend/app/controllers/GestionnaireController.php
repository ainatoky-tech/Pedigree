<?php

namespace App\controllers;

use App\api\Reponse;
use App\api\v1\CommandePresenterV1;
use App\api\v2\CommandePresenterV2;
use Flight;
use App\services\GestionnaireService;
use App\models\Medecin;
use App\models\RendezVous;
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

    // POST /gestion/appointment/report/@id | PUT /api/v1/commandes/@id  ET  PUT /api/v2/commandes/@id
    /*public static function report($id) {
        $req = Flight::request()->data;
        try {
            self::getService()->reportConsultation((int)$id, trim((string)($req->datetime_prevue ?? '')));
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été reporté."));
        } catch (Exception $e) {
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?error=' . urlencode($e->getMessage()));
        }
    }*/
    public static function report($id) {
        $url = Flight::request()->url;
        $isApi = str_starts_with($url, '/api');

        // 1. Vérifier que le rendez-vous existe (obligatoire pour renvoyer 404 en API)
        $details = self::getService()->getDetails((int)$id);
        if (!$details) {
            if ($isApi) {
                \App\api\Reponse::erreur("Rendez-vous introuvable", 404);
                return;
            }
            Flight::halt(404, "Rendez-vous introuvable.");
            return;
        }

        // 2. Récupérer la nouvelle date selon la source (JSON brut pour l'API, formulaire pour le Web)
        if ($isApi) {
            $data = json_decode(Flight::request()->getBody(), true);
            if (!is_array($data)) {
                \App\api\Reponse::erreur("Corps JSON invalide", 400);
                return;
            }
            if (!empty($data['inCorbeille'])) {
                self::getService()->archiveTerminatedAndReported();
                $updated = self::getService()->getDetails((int)$id);
                $formatted = str_starts_with($url, '/api/v2')
                    ? CommandePresenterV2::presenter((array)$updated['rendez_vous'])
                    : CommandePresenterV1::presenter((array)$updated['rendez_vous']);

                Reponse::ok($formatted, 200);
                return;
            }
            // Compatibilité avec les noms de champs v1 (date_cmd) et v2 (date_commande / datetime_prevue)
            $nouvelleDate = trim((string)($data['datetime_prevue'] ?? $data['date_commande'] ?? $data['date_cmd'] ?? ''));
        } else {
            $req = Flight::request()->data;
            $nouvelleDate = trim((string)($req->datetime_prevue ?? ''));
        }

        // 3. Exécuter le report via votre service existant
        try {
            self::getService()->reportConsultation((int)$id, $nouvelleDate);

            // Sortie API (JSON + code 200)
            if ($isApi) {
                $updated = self::getService()->getDetails((int)$id);
                $formatted = str_starts_with($url, '/api/v2')
                    ? \App\api\v2\CommandePresenterV2::presenter((array)$updated['rendez_vous'])
                    : \App\api\v1\CommandePresenterV1::presenter((array)$updated['rendez_vous']);

                \App\api\Reponse::ok($formatted, 200);
                return;
            }

            // Sortie Web classique (votre comportement d'origine)
            Flight::redirect('/gestion/appointment/details/' . (int)$id . '?success=' . urlencode("Le rendez-vous a été reporté."));

        } catch (Exception $e) {
            // Gestion d'erreur de validation (code 400 en API)
            if ($isApi) {
                if (str_starts_with($url, '/api/v2')) {
                    \App\api\Reponse::erreurV2('VALIDATION', $e->getMessage(), ['datetime_prevue' => $e->getMessage()], 400);
                } else {
                    \App\api\Reponse::erreur($e->getMessage(), 400);
                }
                return;
            }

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

    // POST /gestion/appointment/delete-permanently/@id | DELETE /api/v1/commandes/@id
    public static function hardDelete($id) {
        $url = Flight::request()->url;
        $isApi = str_starts_with($url, '/api');

        $delete = self::getService()->executeHardDelete((int)$id);
        if ($isApi) {
            if(!$delete){
                Reponse::erreur("Rendez-vous introuvable ou non supprimable",404);
                return;
            }
            Flight::response()->status(204)->send();
            return;
        }
        if ($delete) {
            Flight::redirect('/gestion/corbeille?success=' . urlencode("Le rendez-vous a été supprimé définitivement."));
            return;
        }

        Flight::redirect('/gestion/corbeille?error=' . urlencode("Le rendez-vous est introuvable dans la corbeille."));
    }
}

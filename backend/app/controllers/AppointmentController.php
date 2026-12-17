<?php

namespace App\controllers;

use App\api\Reponse;
use App\services\AppointmentService;
use Flight;
use Exception;

class AppointmentController {
    private static function getService(): AppointmentService {
        return new AppointmentService();
    }

    public static function showForm() {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            Flight::redirect('/login');
            return;
        }

        $options = self::getService()->getFormOptions($userId);
        Flight::render('appointments/new', [
            'animaux' => $options['animaux'],
            'medecins' => $options['medecins'],
            'cabinets' => $options['cabinets'],
            'error' => Flight::request()->query->error ?? null,
            'success' => Flight::request()->query->success ?? null
        ]);
    }

    public static function submitForm() {
        $url = Flight::request()->url;
        $isApi = str_starts_with($url, '/api');

        if ($isApi) {
            $data = json_decode(Flight::request()->getBody(), true);
            if (!is_array($data)) {
                Reponse::erreur('Corps JSON invalide', 400);
                return;
            }
            // Fallback sur l'utilisateur 1 pour permettre les tests curl sans cookie de session
            $userId = (int)($data['id_utilisateur'] ?? 1);
            $idAnimal = (int)($data['id_animal'] ?? 0);
            $idMedecin = (int)($data['id_medecin'] ?? 0);
            $idCabinet = (int)($data['id_cabinet'] ?? 0);
            $datetime = (string)($data['datetime_prevue'] ?? $data['date_commande'] ?? $data['date_cmd'] ?? '');
        } else {
            $userId = (int)($_SESSION['user_id'] ?? 0);
            if ($userId <= 0) {
                Flight::redirect('/login');
                return;
            }
            $req = Flight::request()->data;
            $idAnimal = (int)($req->id_animal ?? 0);
            $idMedecin = (int)($req->id_medecin ?? 0);
            $idCabinet = (int)($req->id_cabinet ?? 0);
            $datetime = (string)($req->datetime_prevue ?? '');
        }

        try {
            $id = self::getService()->createAppointment( 
                $userId,
                $idAnimal,
                $idMedecin,
                $idCabinet,
                $datetime
            );

            if ($isApi) {
                $prefix = str_starts_with($url, '/api/v2') ? '/api/v2' : '/api/v1';
                Flight::response()->header('Location', "$prefix/commandes/$id");
                Reponse::ok(['id' => $id, 'message' => 'Rendez-vous créé avec succès'], 201);
                return;
            }

            Flight::redirect('/appointments/new?success=' . urlencode("Le rendez-vous n°{$id} a été créé."));
        } catch (Exception $e) {
            if ($isApi) {
                if (str_starts_with($url, '/api/v2')) {
                    Reponse::erreurV2('VALIDATION', $e->getMessage(), ['details' => $e->getMessage()], 400);
                } else {
                    Reponse::erreur($e->getMessage(), 400);
                }
                return;
            }
            Flight::redirect('/appointments/new?error=' . urlencode($e->getMessage()));
        }
    }
}

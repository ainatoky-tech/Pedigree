<?php

namespace App\controllers; 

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
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            Flight::redirect('/login');
            return;
        }

        $req = Flight::request()->data;
        try {
            $id = self::getService()->createAppointment(
                $userId,
                (int)($req->id_animal ?? 0),
                (int)($req->id_medecin ?? 0),
                (int)($req->id_cabinet ?? 0),
                (string)($req->datetime_prevue ?? '')
            );
            Flight::redirect('/appointments/new?success=' . urlencode("Le rendez-vous n°{$id} a été créé."));
        } catch (Exception $e) {
            Flight::redirect('/appointments/new?error=' . urlencode($e->getMessage()));
        }
    }
}

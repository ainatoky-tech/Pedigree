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
        $options = self::getService()->getFormOptions();
        Flight::render('appointments/new', [
            'animaux' => $options['animaux'],
            'medecins' => $options['medecins'],
            'error' => Flight::request()->query->error ?? null,
            'success' => Flight::request()->query->success ?? null
        ]);
    }

    public static function submitForm() {
        $req = Flight::request()->data;
        try {
            $id = self::getService()->createAppointment(
                (int)($req->id_animal ?? 0),
                (int)($req->id_medecin ?? 0),
                (string)($req->datetime_prevue ?? '')
            );
            Flight::redirect('/appointments/new?success=' . urlencode("Le rendez-vous n°{$id} a été créé."));
        } catch (Exception $e) {
            Flight::redirect('/appointments/new?error=' . urlencode($e->getMessage()));
        }
    }
}

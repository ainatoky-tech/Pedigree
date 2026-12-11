<?php

namespace App\controllers;

use Flight;
use App\services\AdminService;
use Exception;

class AdminController {
    private static function getService(): AdminService {
        return new AdminService();
    }

    // GET /admin/staff
    public static function listStaff() {
        $req = Flight::request()->query;
        $roleFilter = $req->role ? trim($req->role) : null;

        // Récupération des listes séparées (Actifs vs Corbeille)
        $staffActif = self::getService()->getStaffList($roleFilter, false);
        $staffCorbeille = self::getService()->getStaffList($roleFilter, true);

        Flight::render('admin_staff', [
            'staffActif' => $staffActif,
            'staffCorbeille' => $staffCorbeille,
            'roleActuel' => $roleFilter,
            'error' => $req->error ?? null,
            'success' => $req->success ?? null
        ]);
    }

    // POST /admin/staff/promote/@id
    public static function promote($id) {
        $req = Flight::request()->data;
        $currentRole = trim($req->current_role);

        try {
            self::getService()->promoteEmployeeToManager((int)$id, $currentRole);
            Flight::redirect('/admin/staff?success=' . urlencode("L'employé a été promu Gestionnaire."));
        } catch (Exception $e) {
            Flight::redirect('/admin/staff?error=' . urlencode($e->getMessage()));
        }
    }

    // POST /admin/staff/trash/@id
    public static function trash($id) {
        self::getService()->moveStaffToTrash((int)$id);
        Flight::redirect('/admin/staff?success=' . urlencode("Le compte a été placé dans la corbeille."));
    }
}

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
        $requestedRole = trim((string)($req->role ?? ''));
        $roleFilter = in_array($requestedRole, ['Utilisateur', 'Gestionnaire'], true)
            ? $requestedRole
            : null;
        $filterError = $requestedRole !== '' && $roleFilter === null
            ? "Le filtre de rôle demandé est invalide."
            : null;

        $staffActif = self::getService()->getStaffList($roleFilter, false);
        $staffCorbeille = self::getService()->getStaffList($roleFilter, true);

        Flight::render('admin/admin_staff', [
            'staffActif' => $staffActif,
            'staffCorbeille' => $staffCorbeille,
            'roleActuel' => $roleFilter,
            'error' => $req->error ?? $filterError,
            'success' => $req->success ?? null
        ]);
    }

    // GET /admin/staff/new
    public static function newStaff() {
        Flight::render('admin/staff_create', [
            'error' => Flight::request()->query->error ?? null
        ]);
    }

    // POST /admin/staff/new
    public static function createStaff() {
        $req = Flight::request()->data;
        try {
            self::getService()->createStaff(
                (string)($req->nom ?? ''),
                (string)($req->prenom ?? ''),
                (string)($req->email ?? ''),
                (string)($req->tel ?? ''),
                (string)($req->password ?? ''),
                (string)($req->password_confirmation ?? ''),
                (string)($req->role ?? '')
            );
            Flight::redirect('/admin/staff?success=' . urlencode("Le compte du membre du personnel a été créé."));
        } catch (Exception $e) {
            Flight::redirect('/admin/staff/new?error=' . urlencode($e->getMessage()));
        }
    }

    // GET /admin/staff/details/@id
    public static function showStaffDetails($id) {
        $staff = self::getService()->getStaffDetails((int)$id);
        if (!$staff) {
            Flight::halt(404, "Membre du personnel introuvable.");
            return;
        }

        Flight::render('admin/staff_details', ['staff' => $staff]);
    }

    // POST /admin/staff/promote/@id
    public static function promote($id) {
        try {
            self::getService()->promoteEmployeeToManager((int)$id);
            Flight::redirect('/admin/staff?success=' . urlencode("L'employé a été promu Gestionnaire."));
        } catch (Exception $e) {
            Flight::redirect('/admin/staff?error=' . urlencode($e->getMessage()));
        }
    }

    // POST /admin/staff/trash/@id
    public static function trash($id) {
        if (self::getService()->moveStaffToTrash((int)$id)) {
            Flight::redirect('/admin/staff?success=' . urlencode("Le compte a été placé dans la corbeille."));
            return;
        }
        Flight::redirect('/admin/staff?error=' . urlencode("Le compte actif est introuvable ou ne peut pas être mis en corbeille."));
    }

    // POST /admin/staff/restore/@id
    public static function restore($id) {
        if (self::getService()->restoreStaffMember((int)$id)) {
            Flight::redirect('/admin/staff?success=' . urlencode("Le compte a été restauré."));
            return;
        }
        Flight::redirect('/admin/staff?error=' . urlencode("Le compte en corbeille est introuvable ou ne peut pas être restauré."));
    }

    // POST /admin/staff/delete-permanently/@id
    public static function deletePermanently($id) {
        if (self::getService()->terminateStaffMember((int)$id)) {
            Flight::redirect('/admin/staff?success=' . urlencode("Le compte a été supprimé définitivement."));
            return;
        }
        Flight::redirect('/admin/staff?error=' . urlencode("Le compte en corbeille est introuvable ou ne peut pas être supprimé."));
    }
}

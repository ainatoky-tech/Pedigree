<?php

namespace App\controllers;

use Flight;
use App\services\AuthService;
use Exception;

class AuthController {
    private static function getService(): AuthService {
        return new AuthService();
    }

    // GET /login
    public static function showLoginForm() {
        Flight::render('login_view', [
            'error' => Flight::request()->query->error ?? null
        ]);
    }

    // POST /login
    public static function processLogin() {
        $req = Flight::request()->data;
        $email = trim($req->email);
        $password = $req->password;

        if (empty($email) || empty($password)) {
            Flight::redirect('/login?error=' . urlencode("Veuillez remplir tous les champs."));
            return;
        }

        try {
            // Validation et peuplement de la session
            self::getService()->login($email, $password);
            
            // Redirection système stricte selon le rôle de la session (Besoin Autorisation)
            switch ($_SESSION['user_role']) {
                case 'Administrateur':
                    Flight::redirect('/admin/staff');
                    break;
                case 'Gestionnaire':
                    Flight::redirect('/gestion/dashboard');
                    break;
                case 'Utilisateur':
                    Flight::redirect('/utilisateur/consultations');
                    break;
                case 'Client':
                    Flight::redirect('/client/consultations');
                    break;
                default:
                    self::getService()->logout();
                    Flight::redirect('/login?error=' . urlencode("Rôle applicatif inconnu."));
                    break;
            }
        } catch (Exception $e) {
            Flight::redirect('/login?error=' . urlencode($e->getMessage()));
        }
    }

    // GET /logout
    public static function executeLogout() {
        self::getService()->logout();
        Flight::redirect('/login?success=' . urlencode("Déconnexion réussie."));
    }
}

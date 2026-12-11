<?php

namespace App\services;

use Flight;
use PDO;
use Exception;

class AuthService {
    /**
     * Valide l'authentification d'un utilisateur face à la base SQLite.
     * Respecte les besoins fondamentaux : protection contre l'énumération de comptes
     * et blocage des profils suspendus (Corbeille logique).
     */
    public function login(string $email, string $password): bool {
        $db = Flight::db();
        
        // On récupère le hash Bcrypt uniquement si le compte n'est pas en corbeille (deleted_at IS NULL)
        $stmt = $db->prepare("
            SELECT u.*, r.libelle as role_libelle 
            FROM utilisateurs u
            JOIN identites i ON u.id_identite = i.id_identite
            JOIN utilisateur_role ur ON u.id_utilisateur = ur.id_utilisateur
            JOIN roles r ON ur.id_role = r.id_role
            WHERE i.email = :email AND u.deleted_at IS NULL 
            LIMIT 1
        ");
        $stmt->execute([':email' => trim($email)]);
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        // Validation sécurisée sans révéler l'existence ou l'absence de l'email
        if ($user && password_verify($password, $user->mdp_hash)) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = (int)$user->id_utilisateur;
            $_SESSION['user_role'] = $user->role_libelle; // Administrateur, Gestionnaire, Utilisateur
            return true;
        }

        // Message volontairement neutre conformément au guide de sécurité d'ITUniversity
        throw new Exception("Identifiants incorrects ou compte suspendu.");
    }

    /**
     * Purge la mémoire et détruit la session active (Déconnexion)
     */
    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = array();
        session_destroy();
    }
}

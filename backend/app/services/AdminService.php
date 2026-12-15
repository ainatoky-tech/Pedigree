<?php

namespace App\services;

use App\models\Utilisateur;
use App\models\Utilisateur_role;
use Exception;

class AdminService {
    /**
     * Liste le personnel de l'entreprise (Filtre de discernement Employé / Gestionnaire)
     */
    public function getStaffList(?string $roleLabel, bool $inTrash = false): array {
        return Utilisateur::getAllStaff($roleLabel, $inTrash);
    }

    /**
     * Modifie le rôle du personnel (Promotion au cran supérieur réservée aux employés uniquement)
     */
    public function promoteEmployeeToManager(int $id_utilisateur): bool {
        return Utilisateur_role::promoteEmployeeToManager($id_utilisateur);
    }

    /**
     * Phase 1 de suppression : mise à la corbeille système
     */
    public function moveStaffToTrash(int $id_utilisateur): bool { 
        return Utilisateur::softDelete($id_utilisateur); 
    }

    /**
     * Sort un membre du personnel de la corbeille admin
     */
    public function restoreStaffMember(int $id_utilisateur): bool { 
        return Utilisateur::restoreStaff($id_utilisateur); 
    }

    /**
     * Phase 2 de suppression : effacement définitif en base de données
     */
    public function terminateStaffMember(int $id_utilisateur): bool { 
        return Utilisateur::hardDeleteStaff($id_utilisateur); 
    }

    public function getStaffDetails(int $id_utilisateur): ?object {
        return Utilisateur::getStaffDetails($id_utilisateur);
    }

    public function createStaff(
        string $nom,
        string $prenom,
        string $email,
        string $tel,
        string $password,
        string $passwordConfirmation,
        string $roleLabel
    ): int {
        $nom = trim($nom);
        $prenom = trim($prenom);
        $email = trim($email);
        $tel = trim($tel);

        if ($nom === '' || $prenom === '' || $email === '' || $tel === '' || $password === '') {
            throw new Exception("Tous les champs sont obligatoires.");
        }
        if (strlen($nom) > 100 || strlen($prenom) > 100 || strlen($email) > 150 || strlen($tel) > 20) {
            throw new Exception("Un ou plusieurs champs dépassent la longueur autorisée.");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'adresse e-mail n'est pas valide.");
        }
        if (strlen($password) < 10) {
            throw new Exception("Le mot de passe doit contenir au moins 10 caractères.");
        }
        if ($password !== $passwordConfirmation) {
            throw new Exception("La confirmation du mot de passe ne correspond pas.");
        }
        if (!in_array($roleLabel, ['Utilisateur', 'Gestionnaire'], true)) {
            throw new Exception("Le rôle demandé n'est pas autorisé.");
        }

        return Utilisateur::createStaff(
            $nom,
            $prenom,
            $email,
            $tel,
            password_hash($password, PASSWORD_DEFAULT),
            $roleLabel
        );
    }
}

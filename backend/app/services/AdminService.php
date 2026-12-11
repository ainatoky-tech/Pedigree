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
    public function promoteEmployeeToManager(int $id_utilisateur, string $currentRole): bool {
        // Règle de contrôle stricte côté serveur (Besoin Autorisation)
        if ($currentRole !== 'Utilisateur') {
            throw new Exception("Opération interdite : Seul un compte employé (Utilisateur) peut passer au cran supérieur.");
        }
        // Mise à jour de la table de liaison, le rôle de Gestionnaire porte l'ID 2
        return Utilisateur_role::updateRole($id_utilisateur, 2);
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
}

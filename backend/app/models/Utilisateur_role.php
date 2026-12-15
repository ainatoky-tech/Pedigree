<?php

namespace App\models;

use Exception;
use PDO;
use Flight;

class Utilisateur_role 
{
    public static function promoteEmployeeToManager(int $id_utilisateur): bool {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmtEligible = $db->prepare("SELECT 1
                                          FROM utilisateurs u
                                          JOIN utilisateur_role ur ON u.id_utilisateur = ur.id_utilisateur
                                          JOIN roles r ON ur.id_role = r.id_role
                                          WHERE u.id_utilisateur = :id
                                            AND u.deleted_at IS NULL
                                            AND r.libelle = 'Utilisateur'
                                          LIMIT 1");
            $stmtEligible->execute([':id' => $id_utilisateur]);
            if (!$stmtEligible->fetchColumn()) {
                throw new Exception("Seul un employé actif peut être promu Gestionnaire.");
            }

            $stmtTargetRole = $db->prepare("SELECT id_role FROM roles WHERE libelle = 'Gestionnaire' LIMIT 1");
            $stmtTargetRole->execute();
            $id_nouveau_role = $stmtTargetRole->fetchColumn();
            if ($id_nouveau_role === false) {
                throw new Exception("Le rôle Gestionnaire est introuvable.");
            }

            $stmtDel = $db->prepare("DELETE FROM utilisateur_role WHERE id_utilisateur = :id_user");
            $stmtDel->execute([':id_user' => $id_utilisateur]);

            $stmtIns = $db->prepare("INSERT INTO utilisateur_role (id_utilisateur, id_role) VALUES (:id_user, :id_role)");
            $stmtIns->execute([
                ':id_user' => $id_utilisateur,
                ':id_role' => (int)$id_nouveau_role
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    } 
}

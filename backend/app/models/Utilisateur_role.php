<?php

namespace App\models;

use Exception;
use PDO;
use Flight;

class Utilisateur_role 
{
    public static function updateRole(int $id_utilisateur, int $id_nouveau_role): bool {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmtDel = $db->prepare("DELETE FROM utilisateur_role WHERE id_utilisateur = :id_user");
            $stmtDel->execute([':id_user' => $id_utilisateur]);

            $stmtIns = $db->prepare("INSERT INTO utilisateur_role (id_utilisateur, id_role) VALUES (:id_user, :id_role)");
            $stmtIns->execute([
                ':id_user' => $id_utilisateur,
                ':id_role' => $id_nouveau_role
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    } 
}

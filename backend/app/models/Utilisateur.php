<?php

namespace App\models;

use Flight;
use PDO;
use Exception;

class Utilisateur {
    private ?int $id_utilisateur;
    private int $id_identite;
    private string $mdp_hash;
    private string $created_at;
    private ?string $deleted_at;

    public function __construct(?int $id_utilisateur, int $id_identite, string $mdp_hash, string $created_at = '', ?string $deleted_at = null) {
        $this->id_utilisateur = $id_utilisateur;
        $this->id_identite = $id_identite;
        $this->mdp_hash = $mdp_hash;
        $this->created_at = $created_at;
        $this->deleted_at = $deleted_at;
    }

    public function getIdUtilisateur(): ?int { return $this->id_utilisateur; }
    public function getIdIdentite(): int { return $this->id_identite; }
    public function getMdpHash(): string { return $this->mdp_hash; }
    public function getCreatedAt(): string { return $this->created_at; }
    public function getDeletedAt(): ?string { return $this->deleted_at; }

    // Inscription transactionnelle avec son rôle d'origine
    public function register(int $id_role): int {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO utilisateurs (id_identite, mdp_hash) VALUES (:id_id, :mdp)");
            $stmt->execute([
                ':id_id' => $this->id_identite,
                ':mdp' => $this->mdp_hash
            ]);
            $this->id_utilisateur = (int)$db->lastInsertId();

            $stmtRole = $db->prepare("INSERT INTO utilisateur_role (id_utilisateur, id_role) VALUES (:user, :role)");
            $stmtRole->execute([':user' => $this->id_utilisateur, ':role' => $id_role]);

            $db->commit();
            return $this->id_utilisateur;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // Suppression logique (Mise à la corbeille admin)
    public static function softDelete(int $id_utilisateur): bool {
        $db = Flight::db();
        $stmt = $db->prepare("UPDATE utilisateurs SET deleted_at = datetime('now') WHERE id_utilisateur = :id");
        return $stmt->execute([':id' => $id_utilisateur]);
    }

    public static function getAllStaff(?string $roleLabel = null, bool $inCorbeille = false): array {
        $db = Flight::db();
        $sql = "SELECT u.id_utilisateur, u.created_at, u.deleted_at, i.nom, i.prenom, i.email, i.tel, r.libelle as role_libelle
                FROM utilisateurs u
                JOIN identites i ON u.id_identite = i.id_identite
                JOIN utilisateur_role ur ON u.id_utilisateur = ur.id_utilisateur
                JOIN roles r ON ur.id_role = r.id_role
                WHERE " . ($inCorbeille ? "u.deleted_at IS NOT NULL" : "u.deleted_at IS NULL");

        $params = [];
        if ($roleLabel) {
            $sql .= " AND r.libelle = :role";
            $params[':role'] = $roleLabel;
        }

        $sql .= " ORDER BY i.nom ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 2. Restaurer un employé mis en corbeille
    public static function restoreStaff(int $id_utilisateur): bool {
        $db = Flight::db();
        $stmt = $db->prepare("UPDATE utilisateurs SET deleted_at = NULL WHERE id_utilisateur = :id");
        return $stmt->execute([':id' => $id_utilisateur]);
    }

    // 3. Suppression définitive d'un employé
    public static function hardDeleteStaff(int $id_utilisateur): bool {
        $db = Flight::db();
        $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = :id AND deleted_at IS NOT NULL");
        return $stmt->execute([':id' => $id_utilisateur]);
    }
}

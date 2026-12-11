<?php

namespace App\models;

use Flight;
use PDO;

class Role {
    private ?int $id_role;
    private string $libelle;

    public function __construct(?int $id_role, string $libelle) {
        $this->id_role = $id_role;
        $this->libelle = $libelle;
    }

    public function getIdRole(): ?int { return $this->id_role; }
    public function getLibelle(): string { return $this->libelle; }

    public static function getAll(): array {
        $db = Flight::db();
        $stmt = $db->query("SELECT * FROM roles ORDER BY id_role ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $roles = [];
        foreach ($rows as $row) {
            $roles[] = new self((int)$row->id_role, $row->libelle);
        }
        return $roles;
    }
}

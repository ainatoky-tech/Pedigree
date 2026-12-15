<?php

namespace App\models;

use Flight;
use PDO;

class StatutRendezVous {
    private ?int $id_statut;
    private string $libelle;

    public function __construct(?int $id_statut, string $libelle) {
        $this->id_statut = $id_statut;
        $this->libelle = $libelle;
    }

    public function getIdStatut(): ?int { return $this->id_statut; }
    public function getLibelle(): string { return $this->libelle; }

    public static function getIdByLabel(string $libelle): ?int {
        $db = Flight::db();
        $stmt = $db->prepare("SELECT id_statut FROM statut_rendez_vous WHERE libelle = :libelle");
        $stmt->execute([':libelle' => $libelle]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int)$id;
    }

    public static function getAll(): array {
        $db = Flight::db();
        $stmt = $db->query("SELECT * FROM statut_rendez_vous ORDER BY id_statut ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $statuts = [];
        foreach ($rows as $row) {
            $statuts[] = new self((int)$row->id_statut, $row->libelle);
        }
        return $statuts;
    }
}

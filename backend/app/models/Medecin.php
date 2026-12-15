<?php

namespace App\models;

use Flight;
use PDO;

class Medecin {
    private ?int $id_medecin;
    private int $id_identite;
    private string $nom;
    private string $prenom;
    private int $id_cabinet;
    private string $cabinet;

    public function __construct(?int $id_medecin, int $id_identite, string $nom = '', string $prenom = '', int $id_cabinet = 0, string $cabinet = '') {
        $this->id_medecin = $id_medecin;
        $this->id_identite = $id_identite;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->id_cabinet = $id_cabinet;
        $this->cabinet = $cabinet;
    }

    public function getIdMedecin(): ?int { return $this->id_medecin; }
    public function getIdIdentite(): int { return $this->id_identite; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getIdCabinet(): int { return $this->id_cabinet; }
    public function getCabinet(): string { return $this->cabinet; }

    // Récupération de tous les vétérinaires avec leurs fiches d'identité respectives
    public static function getAllWithDetails(): array {
        $db = Flight::db();
        $sql = "SELECT m.id_medecin, m.id_identite, i.nom, i.prenom, m.id_cabinet, c.nom as cabinet
                FROM medecins m 
                JOIN identites i ON m.id_identite = i.id_identite 
                LEFT JOIN cabinets c ON m.id_cabinet = c.id_cabinet
                ORDER BY i.nom ASC";
        
        $stmt = $db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $medecins = [];
        foreach ($rows as $row) {
            $medecins[] = new self(
                (int)$row->id_medecin,
                (int)$row->id_identite,
                $row->nom,
                $row->prenom,
                (int)($row->id_cabinet ?? 0),
                (string)($row->cabinet ?? '')
            );
        }
        return $medecins;
    }

    
}

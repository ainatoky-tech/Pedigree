<?php

namespace App\models;

use Flight;
use PDO;

class Medecin {
    private ?int $id_medecin;
    private int $id_identite;
    

    public function __construct(?int $id_medecin, int $id_identite, string $nom = '', string $prenom = '') {
        $this->id_medecin = $id_medecin;
        $this->id_identite = $id_identite;
    }

    public function getIdMedecin(): ?int { return $this->id_medecin; }
    public function getIdIdentite(): int { return $this->id_identite; }

    // Récupération de tous les vétérinaires avec leurs fiches d'identité respectives
    public static function getAllWithDetails(): array {
        $db = Flight::db();
        $sql = "SELECT m.id_medecin, m.id_identite, i.nom, i.prenom 
                FROM medecins m 
                JOIN identites i ON m.id_identite = i.id_identite 
                ORDER BY i.nom ASC";
        
        $stmt = $db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $medecins = [];
        foreach ($rows as $row) {
            $medecins[] = new self((int)$row->id_medecin, (int)$row->id_identite, $row->nom, $row->prenom);
        }
        return $medecins;
    }

    
}

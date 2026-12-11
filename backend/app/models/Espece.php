<?php

namespace App\models;

use Flight;
use PDO;

class Espece {
    private ?int $id_species;
    private string $titre;

    public function __construct(?int $id_species, string $titre) {
        $this->id_species = $id_species;
        $this->titre = $titre;
    }

    public function getIdSpecies(): ?int { return $this->id_species; }
    public function getTitre(): string { return $this->titre; }

    // Insertion d'une nouvelle espèce
    public function save(): int {
        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO espece (titre) VALUES (:titre)");
        $stmt->execute([':titre' => $this->titre]);
        $this->id_species = (int)$db->lastInsertId();
        return $this->id_species;
    }

    // Récupération globale pour alimenter un formulaire d'ajout d'animal
    public static function getAll(): array {
        $db = Flight::db();
        $stmt = $db->query("SELECT * FROM espece ORDER BY titre ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $especes = [];
        foreach ($rows as $row) {
            $especes[] = new self((int)$row->id_species, $row->titre);
        }
        return $especes;
    }
}

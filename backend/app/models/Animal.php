<?php

namespace App\models;

use Flight;
use PDO;

class Animal {
    private ?int $id_animal;
    private int $id_client;
    private string $nom_animal;
    private int $id_species;
    private ?int $id_utilisateur;

    public function __construct(?int $id_animal, int $id_client, string $nom_animal, int $id_species, ?int $id_utilisateur = null) {
        $this->id_animal = $id_animal;
        $this->id_client = $id_client;
        $this->nom_animal = $nom_animal;
        $this->id_species = $id_species;
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getIdAnimal(): ?int { return $this->id_animal; }
    public function getIdClient(): int { return $this->id_client; }
    public function getNomAnimal(): string { return $this->nom_animal; }
    public function getIdSpecies(): int { return $this->id_species; }

    public function save(): int {
        if ($this->id_utilisateur === null) {
            throw new \LogicException("Un animal doit être rattaché à un utilisateur.");
        }

        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO animal (id_client, id_utilisateur, nom_animal, id_species)
                              VALUES (:client, :utilisateur, :nom, :species)");
        $stmt->execute([
            ':client' => $this->id_client,
            ':utilisateur' => $this->id_utilisateur,
            ':nom' => $this->nom_animal,
            ':species' => $this->id_species
        ]);
        $this->id_animal = (int)$db->lastInsertId();
        return $this->id_animal;
    }

    // Jointure pour récupérer la liste complète des patients (Évite le problème N+1)
    public static function getAllWithOwners(): array {
        $db = Flight::db();
        $sql = "SELECT a.id_animal, a.nom_animal, e.titre as espece, i.nom as nom_maitre, i.prenom as prenom_maitre 
                FROM animal a
                JOIN espece e ON a.id_species = e.id_species
                JOIN clients c ON a.id_client = c.id_client
                JOIN identites i ON c.id_identite = i.id_identite";
        return $db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getOwnedByUser(int $id_utilisateur): array {
        $db = Flight::db();
        $stmt = $db->prepare("SELECT a.id_animal, a.nom_animal, e.titre as espece,
                                    i.nom as nom_maitre, i.prenom as prenom_maitre
                             FROM animal a
                             JOIN espece e ON a.id_species = e.id_species
                             JOIN clients c ON a.id_client = c.id_client
                             JOIN identites i ON c.id_identite = i.id_identite
                             WHERE a.id_utilisateur = :id_utilisateur
                             ORDER BY a.nom_animal");
        $stmt->execute([':id_utilisateur' => $id_utilisateur]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}

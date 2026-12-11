<?php

namespace App\models;

use Flight;
use PDO;

class Identite {
    private ?int $id_identite;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $tel;

    public function __construct(?int $id_identite, string $nom, string $prenom, string $email, string $tel) {
        $this->id_identite = $id_identite;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->tel = $tel;
    }

    public function getIdIdentite(): ?int { return $this->id_identite; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getEmail(): string { return $this->email; }
    public function getTel(): string { return $this->tel; }

    // Enregistrement en base via Flight
    public function save(): int {
        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO identites (nom, prenom, email, tel) VALUES (:nom, :prenom, :email, :tel)");
        $stmt->execute([
            ':nom' => $this->nom,
            ':prenom' => $this->prenom,
            ':email' => $this->email,
            ':tel' => $this->tel
        ]);
        $this->id_identite = (int)$db->lastInsertId();
        return $this->id_identite;
    }

    public static function findById(int $id): ?self {
        $db = Flight::db();
        $stmt = $db->prepare("SELECT * FROM identites WHERE id_identite = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$row) return null;
        return new self((int)$row->id_identite, $row->nom, $row->prenom, $row->email, $row->tel);
    }
}
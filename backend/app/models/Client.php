<?php

namespace App\models;

use Flight;
use PDO;

class Client {
    private ?int $id_client;
    private int $id_identite;
    private string $nom;
    private string $prenom;
    

    public function __construct(?int $id_client, int $id_identite, string $nom = '', string $prenom = '') {
        $this->id_client = $id_client;
        $this->id_identite = $id_identite;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }

    public function getIdClient(): ?int { return $this->id_client; }
    public function getIdIdentite(): int { return $this->id_identite; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }

    // Liaison d'une identité existante en tant que client
    public function save(): int {
        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO clients (id_identite) VALUES (:id_identite)");
        $stmt->execute([':id_identite' => $this->id_identite]);
        $this->id_client = (int)$db->lastInsertId();
        return $this->id_client;
    }

    // Récupération de tous les clients avec leurs fiches de contact
    public static function getAllWithDetails(): array {
        $db = Flight::db();
        $sql = "SELECT c.id_client, c.id_identite, i.nom, i.prenom 
                FROM clients c 
                JOIN identites i ON c.id_identite = i.id_identite 
                ORDER BY i.nom ASC";
        
        $stmt = $db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $clients = [];
        foreach ($rows as $row) {
            $clients[] = new self((int)$row->id_client, (int)$row->id_identite, $row->nom, $row->prenom);
        }
        return $clients;
    }
}

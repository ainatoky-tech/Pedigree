<?php

namespace App\models;

use Flight;
use PDO;

class ReportRendezVous {
    private ?int $id_report;
    private int $id_rendez_vous;
    private string $date_consultation_origine;
    private string $date_report;
    private string $date_modification;

    public function __construct(?int $id_report, int $id_rendez_vous, string $date_consultation_origine, string $date_report, string $date_modification = '') {
        $this->id_report = $id_report;
        $this->id_rendez_vous = $id_rendez_vous;
        $this->date_consultation_origine = $date_consultation_origine;
        $this->date_report = $date_report;
        $this->date_modification = $date_modification;
    }

    public function getIdReport(): ?int { return $this->id_report; }
    public function getIdRendezVous(): int { return $this->id_rendez_vous; }
    public function getDateConsultationOrigine(): string { return $this->date_consultation_origine; }
    public function getDateReport(): string { return $this->date_report; }
    public function getDateModification(): string { return $this->date_modification; }

    // Enregistrement d'une ligne d'historique lors d'un report
    public function save(): bool {
        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO report_rendez_vous (id_rendez_vous, date_consultation_origine, date_report) 
                             VALUES (:id_rdv, :origine, :report)");
        return $stmt->execute([
            ':id_rdv' => $this->id_rendez_vous,
            ':origine' => $this->date_consultation_origine,
            ':report' => $this->date_report
        ]);
    }

    // Récupération de l'historique complet des décalages d'un rendez-vous précis
    public static function getHistoryByAppointment(int $id_rendez_vous): array {
        $db = Flight::db();
        $stmt = $db->prepare("SELECT * FROM report_rendez_vous WHERE id_rendez_vous = :id ORDER BY date_modification ASC");
        $stmt->execute([':id' => $id_rendez_vous]);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $reports = [];
        foreach ($rows as $row) {
            $reports[] = new self((int)$row->id_report, (int)$row->id_rendez_vous, $row->date_consultation_origine, $row->date_report, $row->date_modification);
        }
        return $reports;
    }
}

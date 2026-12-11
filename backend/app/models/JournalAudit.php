<?php

namespace App\models;

use Flight;
use PDO;

class JournalAudit {
    private ?int $id_journalisation;
    private int $id_rendez_vous;
    private string $action;
    private string $date_action;

    public function __construct(?int $id_journalisation, int $id_rendez_vous, string $action, string $date_action = '') {
        $this->id_journalisation = $id_journalisation;
        $this->id_rendez_vous = $id_rendez_vous;
        $this->action = $action;
        $this->date_action = $date_action;
    }

    public function getIdJournalisation(): ?int { return $this->id_journalisation; }
    public function getIdRendezVous(): int { return $this->id_rendez_vous; }
    public function getAction(): string { return $this->action; }
    public function getDateAction(): string { return $this->date_action; }

    public static function getFilteredLogs(
        ?string $action = null,
        ?int $id_rendez_vous = null,
        ?string $date_debut = null,
        ?string $date_fin = null
    ): array {
        $db = Flight::db();

        $sql = "SELECT j.*, r.datetime_prevue, r.cabinet,
                       (SELECT rr.date_report
                        FROM report_rendez_vous rr
                        WHERE rr.id_rendez_vous = j.id_rendez_vous
                        ORDER BY rr.id_report DESC
                        LIMIT 1) AS derniere_date_report
                FROM journal_audit j
                LEFT JOIN rendez_vous r ON j.id_rendez_vous = r.id_rendez_vous
                WHERE 1=1";

        $params = [];

        if ($action) {
            $sql .= " AND j.action = :action";
            $params[':action'] = $action;
        }
        if ($id_rendez_vous) {
            $sql .= " AND j.id_rendez_vous = :id_rdv";
            $params[':id_rdv'] = $id_rendez_vous;
        }
        if ($date_debut) {
            $debut = strlen($date_debut) === 10 ? $date_debut . ' 00:00:00' : $date_debut;
            $sql .= " AND j.date_action >= :date_debut";
            $params[':date_debut'] = $debut;
        }
        if ($date_fin) {
            $fin = strlen($date_fin) === 10 ? $date_fin . ' 23:59:59' : $date_fin;
            $sql .= " AND j.date_action <= :date_fin";
            $params[':date_fin'] = $fin;
        }

        $sql .= " ORDER BY j.date_action DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getFullLogs(): array {
        return self::getFilteredLogs();
    }
}

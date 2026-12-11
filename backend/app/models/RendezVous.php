<?php

namespace App\models;

use Flight;
use PDO;
use Exception;

class RendezVous {
    private ?int $id_rendez_vous;
    private int $id_animal;
    private int $id_medecin;
    private string $cabinet;
    private string $datetime_prevue;
    private int $id_statut;
    private bool $inCorbeille;

    public function __construct(?int $id_rendez_vous, int $id_animal, int $id_medecin, string $cabinet, string $datetime_prevue, int $id_statut, bool $inCorbeille = false) {
        $this->id_rendez_vous = $id_rendez_vous;
        $this->id_animal = $id_animal;
        $this->id_medecin = $id_medecin;
        $this->cabinet = $cabinet;
        $this->datetime_prevue = $datetime_prevue;
        $this->id_statut = $id_statut;
        $this->inCorbeille = $inCorbeille;
    }

    // Création d'une consultation avec journalisation d'audit automatique
    public function save(): int {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO rendez_vous (id_animal, id_medecin, cabinet, datetime_prevue, id_statut, inCorbeille) 
                                 VALUES (:animal, :medecin, :cabinet, :dt, :statut, :corbeille)");
            $stmt->execute([
                ':animal' => $this->id_animal,
                ':medecin' => $this->id_medecin,
                ':cabinet' => $this->cabinet,
                ':dt' => $this->datetime_prevue,
                ':statut' => $this->id_statut,
                ':corbeille' => $this->inCorbeille ? 1 : 0
            ]);
            $this->id_rendez_vous = (int)$db->lastInsertId();

            // Trace d'audit automatique obligatoire
            $stmtAudit = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action) VALUES (:id, 'creer')");
            $stmtAudit->execute([':id' => $this->id_rendez_vous]);

            $db->commit();
            return $this->id_rendez_vous;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // Gestion de l'historique des reports successifs
    public static function report(int $id_rdv, string $ancienne_date, string $nouvelle_date): bool {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmtReport = $db->prepare("INSERT INTO report_rendez_vous (id_rendez_vous, date_consultation_origine, date_report) 
                                        VALUES (:id, :ancienne, :nouvelle)");
            $stmtReport->execute([':id' => $id_rdv, ':ancienne' => $ancienne_date, ':nouvelle' => $nouvelle_date]);

            $stmtUpdate = $db->prepare("UPDATE rendez_vous SET id_statut = 2, datetime_prevue = :nouvelle WHERE id_rendez_vous = :id");
            $stmtUpdate->execute([':nouvelle' => $nouvelle_date, ':id' => $id_rdv]);

            $stmtAudit = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action) VALUES (:id, 'reporté')");
            $stmtAudit->execute([':id' => $id_rdv]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }


    public static function getFilteredAppointments(
        ?int $id_medecin = null,
        ?int $id_statut = null,
        ?string $cabinet = null,
        ?string $date_debut = null,
        ?string $date_fin = null,
        ?string $search_medecin = null,
        ?string $search_client = null,
        bool $inCorbeille = false,
        bool $uniquement_reportes = false
    ): array {
        $db = Flight::db();

        $sql = "SELECT DISTINCT r.*, a.nom_animal, i_c.nom as nom_client, i_c.prenom as prenom_client,
                       i_m.nom as nom_medecin, i_m.prenom as prenom_medecin, s.libelle as statut_libelle
                FROM rendez_vous r
                JOIN animal a ON r.id_animal = a.id_animal
                JOIN clients c ON a.id_client = c.id_client
                JOIN identites i_c ON c.id_identite = i_c.id_identite
                JOIN medecins m ON r.id_medecin = m.id_medecin
                JOIN identites i_m ON m.id_identite = i_m.id_identite
                JOIN statut_rendez_vous s ON r.id_statut = s.id_statut
                LEFT JOIN report_rendez_vous rr ON rr.id_rendez_vous = r.id_rendez_vous
                WHERE r.inCorbeille = :in_corbeille";

        $params = [':in_corbeille' => $inCorbeille ? 1 : 0];

        if ($id_medecin) {
            $sql .= " AND r.id_medecin = :id_medecin";
            $params[':id_medecin'] = $id_medecin;
        }
        if ($id_statut) {
            $sql .= " AND r.id_statut = :id_statut";
            $params[':id_statut'] = $id_statut;
        }
        if ($cabinet) {
            $sql .= " AND r.cabinet = :cabinet";
            $params[':cabinet'] = $cabinet;
        }
        if ($uniquement_reportes) {
            $sql .= " AND (r.id_statut = 2 OR rr.id_report IS NOT NULL)";
        }
        if ($date_debut) {
            $debut = strlen($date_debut) === 10 ? $date_debut . ' 00:00:00' : $date_debut;
            $sql .= " AND r.datetime_prevue >= :date_debut";
            $params[':date_debut'] = $debut;
        }
        if ($date_fin) {
            $fin = strlen($date_fin) === 10 ? $date_fin . ' 23:59:59' : $date_fin;
            $sql .= " AND r.datetime_prevue <= :date_fin";
            $params[':date_fin'] = $fin;
        }
        if ($search_medecin) {
            $sql .= " AND (i_m.nom LIKE :search_medecin OR i_m.prenom LIKE :search_medecin_prenom)";
            $params[':search_medecin'] = "%$search_medecin%";
            $params[':search_medecin_prenom'] = "%$search_medecin%";
        }
        if ($search_client) {
            $sql .= " AND (i_c.nom LIKE :search_client OR i_c.prenom LIKE :search_client_prenom)";
            $params[':search_client'] = "%$search_client%";
            $params[':search_client_prenom'] = "%$search_client%";
        }

        $sql .= " ORDER BY r.datetime_prevue DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function findDetailsById(int $id_rdv): ?array {
        $db = Flight::db();
        $sql = "SELECT r.*, a.nom_animal, e.titre as espece,
                       i_c.nom as nom_client, i_c.prenom as prenom_client, i_c.email as email_client, i_c.tel as tel_client,
                       i_m.nom as nom_medecin, i_m.prenom as prenom_medecin,
                       s.libelle as statut_libelle
                FROM rendez_vous r
                JOIN animal a ON r.id_animal = a.id_animal
                JOIN espece e ON a.id_species = e.id_species
                JOIN clients c ON a.id_client = c.id_client
                JOIN identites i_c ON c.id_identite = i_c.id_identite
                JOIN medecins m ON r.id_medecin = m.id_medecin
                JOIN identites i_m ON m.id_identite = i_m.id_identite
                JOIN statut_rendez_vous s ON r.id_statut = s.id_statut
                WHERE r.id_rendez_vous = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id_rdv]);
        $rdv = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$rdv) {
            return null;
        }

        $reports = ReportRendezVous::getHistoryByAppointment($id_rdv);

        return [
            'rendez_vous' => $rdv,
            'reports' => $reports
        ];
    }

    // 2. Mettre les consultations terminées et repoussées dans la corbeille
    public static function bulkTrashTerminatedAndReported(): bool {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            // Récupération des IDs terminés (4) ou repoussés (2) pour l'audit
            $stmtSelect = $db->query("SELECT id_rendez_vous FROM rendez_vous WHERE id_statut IN (2, 4) AND inCorbeille = 0");
            $ids = $stmtSelect->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($ids)) {
                $db->exec("UPDATE rendez_vous SET inCorbeille = 1 WHERE id_statut IN (2, 4) AND inCorbeille = 0");
                $stmtAudit = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action) VALUES (:id, 'en corbeille')");
                foreach ($ids as $id) {
                    $stmtAudit->execute([':id' => $id]);
                }
            }
            $db->commit();
            return true;
        } catch (Exception $e) { $db->rollBack(); throw $e; }
    }

    // 3. Bouton Suppression définitive (Corbeille)
    public static function hardDelete(int $id_rdv): bool {
        $db = Flight::db();
        $stmt = $db->prepare("DELETE FROM rendez_vous WHERE id_rendez_vous = :id AND inCorbeille = 1");
        return $stmt->execute([':id' => $id_rdv]);
    }

    // 4. Bouton Restauration (Corbeille)
    public static function restore(int $id_rdv): bool {
        $db = Flight::db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE rendez_vous SET inCorbeille = 0 WHERE id_rendez_vous = :id");
            $stmt->execute([':id' => $id_rdv]);
            $stmtAudit = $db->prepare("INSERT INTO journal_audit (id_rendez_vous, action) VALUES (:id, 'restaurer')");
            $stmtAudit->execute([':id' => $id_rdv]);
            $db->commit();
            return true;
        } catch (Exception $e) { $db->rollBack(); throw $e; }
    }

}

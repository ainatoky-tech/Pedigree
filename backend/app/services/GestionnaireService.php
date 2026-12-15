<?php

namespace App\services;

use App\models\RendezVous;
use DateTimeImmutable;
use Exception;

class GestionnaireService {
    /**
     * Intercepte et transmet les filtres croisés saisis par le manager
     */
    public function getConsultations(?int $medId, ?int $statutId, ?string $cab, ?string $start, ?string $end, ?string $searchMed, ?string $searchCli, bool $inTrash = false, bool $onlyReported = false): array {
        return RendezVous::getFilteredAppointments($medId, $statutId, $cab, $start, $end, $searchMed, $searchCli, $inTrash, $onlyReported);
    }

    /**
     * Extrait le rendez-vous d'origine et la chronologie de ses reports successifs
     */
    public function getDetails(int $id_rdv): ?array {
        return RendezVous::findDetailsById($id_rdv);
    }

    /**
     * Valide et exécute le report d'une consultation (Règle métier de non-écrasement)
     */
    public function reportConsultation(int $id_rdv, string $nouvelle_date): bool {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $nouvelle_date);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            !$date
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i') !== $nouvelle_date
        ) {
            throw new Exception("La nouvelle date de report est invalide.");
        }
        return RendezVous::report($id_rdv, $date->format('Y-m-d H:i:s'));
    }

    public function cancelAppointment(int $id_rdv): bool {
        return RendezVous::changeStatus($id_rdv, 'Annulé');
    }

    public function completeAppointment(int $id_rdv): bool {
        return RendezVous::changeStatus($id_rdv, 'Terminé');
    }

    /**
     * Déplace d'un coup toutes les consultations 'Terminé' et 'Repoussé' vers la corbeille
     */
    public function archiveTerminatedAndReported(): bool {
        return RendezVous::bulkTrashTerminatedAndReported();
    }

    /**
     * Actions directes de maintenance sur la corbeille
     */
    public function executeRestore(int $id_rdv): bool { return RendezVous::restore($id_rdv); }
    public function executeHardDelete(int $id_rdv): bool { return RendezVous::hardDelete($id_rdv); }
}

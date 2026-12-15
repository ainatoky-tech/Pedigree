<?php

namespace App\services;

use App\models\Animal;
use App\models\Medecin;
use App\models\RendezVous;
use App\models\StatutRendezVous;
use DateTimeImmutable;
use Exception;
use Flight;

class AppointmentService {
    public function getFormOptions(): array {
        return [
            'animaux' => Animal::getAllWithOwners(),
            'medecins' => Medecin::getAllWithDetails()
        ];
    }

    public function createAppointment(int $id_animal, int $id_medecin, string $dateTimeLocal): int {
        if ($id_animal <= 0 || $id_medecin <= 0) {
            throw new Exception("Sélectionnez un animal et un médecin.");
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateTimeLocal);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            !$date
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i') !== $dateTimeLocal
        ) {
            throw new Exception("La date et l'heure du rendez-vous sont invalides.");
        }

        $db = Flight::db();
        $stmtAnimal = $db->prepare("SELECT 1 FROM animal WHERE id_animal = :id");
        $stmtAnimal->execute([':id' => $id_animal]);
        if (!$stmtAnimal->fetchColumn()) {
            throw new Exception("L'animal sélectionné est introuvable.");
        }

        $stmtMedecin = $db->prepare("SELECT m.id_cabinet, c.nom
                                     FROM medecins m
                                     JOIN cabinets c ON c.id_cabinet = m.id_cabinet
                                     WHERE m.id_medecin = :id");
        $stmtMedecin->execute([':id' => $id_medecin]);
        $medecin = $stmtMedecin->fetch(\PDO::FETCH_OBJ);
        if (!$medecin) {
            throw new Exception("Le médecin sélectionné est introuvable.");
        }

        $idStatut = StatutRendezVous::getIdByLabel('Planifié');
        if ($idStatut === null) {
            throw new Exception("Le statut Planifié est introuvable.");
        }

        $appointment = new RendezVous(
            null,
            $id_animal,
            $id_medecin,
            (int)$medecin->id_cabinet,
            $medecin->nom,
            $date->format('Y-m-d H:i:s'),
            $idStatut
        );
        return $appointment->save();
    }
}

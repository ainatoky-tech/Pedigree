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
    public function getFormOptions(int $id_utilisateur): array {
        $db = Flight::db();
        return [
            'animaux' => Animal::getOwnedByUser($id_utilisateur),
            'medecins' => Medecin::getAllWithDetails(),
            'cabinets' => $db->query('SELECT id_cabinet, nom FROM cabinets ORDER BY nom')->fetchAll(\PDO::FETCH_OBJ)
        ];
    }

    public function createAppointment(int $id_utilisateur, int $id_animal, int $id_medecin, int $id_cabinet, string $dateTimeLocal): int {
        if ($id_utilisateur <= 0 || $id_animal <= 0 || $id_medecin <= 0 || $id_cabinet <= 0) {
            throw new Exception("Sélectionnez un animal, un médecin et un cabinet.");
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
        $stmtAnimal = $db->prepare('SELECT 1 FROM animal
                                    WHERE id_animal = :id AND id_utilisateur = :id_utilisateur');
        $stmtAnimal->execute([':id' => $id_animal, ':id_utilisateur' => $id_utilisateur]);
        if (!$stmtAnimal->fetchColumn()) {
            throw new Exception("Cet animal ne vous appartient pas ou est introuvable.");
        }

        $stmtMedecin = $db->prepare('SELECT 1 FROM medecins WHERE id_medecin = :id');
        $stmtMedecin->execute([':id' => $id_medecin]);
        if (!$stmtMedecin->fetchColumn()) {
            throw new Exception("Le médecin sélectionné est introuvable.");
        }

        $stmtCabinet = $db->prepare('SELECT nom FROM cabinets WHERE id_cabinet = :id');
        $stmtCabinet->execute([':id' => $id_cabinet]);
        $cabinet = $stmtCabinet->fetchColumn();
        if ($cabinet === false) {
            throw new Exception("Le cabinet sélectionné est introuvable.");
        }

        $idStatut = StatutRendezVous::getIdByLabel('Planifié');
        if ($idStatut === null) {
            throw new Exception("Le statut Planifié est introuvable.");
        }

        $appointment = new RendezVous(
            null,
            $id_animal,
            $id_medecin,
            $id_cabinet,
            $cabinet,
            $date->format('Y-m-d H:i:s'),
            $idStatut
        );
        return $appointment->save();
    }
}

<?php

namespace App\controllers;

use Flight;

class UtilisateurController {
    public static function consultations(): void {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            Flight::redirect('/login');
            return;
        }

        $db = Flight::db();
        $stmt = $db->prepare("
            SELECT r.datetime_prevue, r.cabinet, a.nom_animal, e.titre AS espece,
                   i_c.nom AS nom_client, i_c.prenom AS prenom_client,
                   s.libelle AS statut,
                   COALESCE(NULLIF(r.cabinet, ''), cab.nom) AS nom_cabinet
            FROM utilisateurs u
            JOIN animal a ON a.id_utilisateur = u.id_utilisateur
            JOIN rendez_vous r ON r.id_animal = a.id_animal
            JOIN medecins m ON m.id_medecin = r.id_medecin
            JOIN espece e ON e.id_species = a.id_species
            JOIN clients cl ON cl.id_client = a.id_client
            JOIN identites i_c ON i_c.id_identite = cl.id_identite
            JOIN statut_rendez_vous s ON s.id_statut = r.id_statut
            LEFT JOIN cabinets cab ON cab.id_cabinet = COALESCE(r.id_cabinet, m.id_cabinet)
            WHERE u.id_utilisateur = :user_id
              AND u.deleted_at IS NULL
              AND r.inCorbeille = 0
            ORDER BY r.datetime_prevue DESC
        ");
        $stmt->execute([':user_id' => $userId]);

        Flight::render('utilisateur/consultations', [
            'consultations' => $stmt->fetchAll(\PDO::FETCH_OBJ)
        ]);
    }
}

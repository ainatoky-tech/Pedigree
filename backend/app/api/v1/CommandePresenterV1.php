<?php
namespace App\api\v1;

class CommandePresenterV1 {
    public static function presenter(array $c): array {
        // La v1 renvoie exactement les champs bruts tels que la base SQLite les fournit
        return [
            'id'       => (int)($c['id_rendez_vous'] ?? 0),
            'client'   => trim(($c['prenom_client'] ?? '') . ' ' . ($c['nom_client'] ?? '')),
            'animal'   => $c['nom_animal'] ?? '',
            'cabinet'  => $c['cabinet'] ?? '',
            'statut'   => $c['statut_libelle'] ?? '',
            'date_cmd' => substr($c['datetime_prevue'] ?? '', 0, 10) // Format 'AAAA-MM-JJ'
        ];
    }
}

<?php
namespace App\api\v2;

class CommandePresenterV2 {
    public static function presenter(array $c): array {
        // La v2 applique les changements du cahier : renommage de date_cmd, structuration en objet
        return [
            'id'            => (int)($c['id_rendez_vous'] ?? 0),
            'client'        => trim(($c['prenom_client'] ?? '') . ' ' . ($c['nom_client'] ?? '')),
            'patient'       => [
                'animal'  => $c['nom_animal'] ?? '',
                'cabinet' => $c['cabinet'] ?? ''
            ],
            'statut'        => $c['statut_libelle'] ?? '',
            'date_commande' => substr($c['datetime_prevue'] ?? '', 0, 10) // Champ renommé en V2
        ];
    }
}

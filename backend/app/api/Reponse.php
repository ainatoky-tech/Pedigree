<?php

namespace App\api;

use Flight;

class Reponse {
    public static function ok($data, int $code = 200): void{
        Flight::json($data,$code);
    }
    // Format imposé pour la V1 (message simple)
    public static function erreur(string $message, int $code): void {
        Flight::json(['erreur' => $message], $code);
    }

     // Format enrichi imposé pour la V2 (code, message et détail par champ)
    public static function erreurV2(string $codeStr, string $message, array $champs = [], int $httpCode = 400): void {
        Flight::json([
            'erreur' => [
                'code' => $codeStr,
                'message' => $message,
                'champs' => $champs
            ]
        ], $httpCode);
    }
}

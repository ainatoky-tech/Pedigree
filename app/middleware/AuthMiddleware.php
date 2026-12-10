<?php
namespace App\Middleware;

use Flight;

class AuthMiddleware {
    public static function verifierAcces() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $request = Flight::request();
        $url = parse_url($request->url, PHP_URL_PATH) ?: '/';
        $role = $_SESSION['user_role'] ?? 'visiteur';

        if (strpos($url, '/admin') === 0 && $role !== 'administrateur') {
            self::refuser("Accès réservé à l'administrateur.");
        }

        if (
            strpos($url, '/gestion') === 0
            && !in_array($role, ['gestionnaire', 'administrateur'], true)
        ) {
            self::refuser("Accès réservé à l'équipe de gestion.");
        }

        if (strpos($url, '/espace') === 0 && $role !== 'utilisateur') {
            self::refuser("Accès réservé aux adhérents connectés.");
        }

    }

    private static function refuser(string $message): void {
        ob_start();
        Flight::view()->render('public/403', [
            'message' => $message,
            'role' => $_SESSION['user_role'] ?? 'visiteur',
        ]);
        Flight::halt(403, (string) ob_get_clean());
    }
}

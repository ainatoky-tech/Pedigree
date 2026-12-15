<?php
// app/Middleware/AuthMiddleware.php

namespace App\Middleware;

use Flight;

class AuthMiddleware {
    /**
     * Intercepte chaque requête système et valide les droits d'accès
     * en fonction du rôle stocké en session et du préfixe de l'URL.
     */
    public static function verifierAcces() {
        // Activation indispensable des sessions pour lire l'état de connexion
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $request = Flight::request();
        $url = parse_url($request->url, PHP_URL_PATH) ?: '/';
        
        // Sécurité : Si l'utilisateur n'est pas connecté, son rôle par défaut est 'visiteur'
        // On récupère le rôle de la session en ignorant la casse (minuscules) pour éviter les blocages
        $role = isset($_SESSION['user_role']) ? strtolower($_SESSION['user_role']) : 'visiteur';

        // 1. ESPACE ADMINISTRATEUR (Routes commençant par /admin)
        if (strpos($url, '/admin') === 0 && $role !== 'administrateur') {
            self::refuser("Accès interdit : Cet espace est réservé exclusivement à l'administrateur système.");
        }

        // 2. ESPACE GESTIONNAIRE
        if ((strpos($url, '/gestion/') === 0 || $url === '/gestion') && $role !== 'gestionnaire') {
            self::refuser("Accès interdit : Cet espace requiert les privilèges de l'équipe de gestion.");
        }

        // 3. ESPACE EMPLOYÉ / ADHÉRENT (Routes de planification commençant par /appointments)
        if (strpos($url, '/appointments') === 0 && $role !== 'utilisateur') {
            self::refuser("Accès interdit : Cet espace est réservé aux employés connectés.");
        }

        if (strpos($url, '/client') === 0 && $role !== 'client') {
            self::refuser("Accès interdit : Cet espace est réservé aux clients connectés.");
        }

        if (strpos($url, '/utilisateur') === 0 && $role !== 'utilisateur') {
            self::refuser("Accès interdit : Cet espace est réservé aux employés connectés.");
        }
    }

    /**
     * Interrompt la requête HTTP et affiche un message propre d'interdiction (Erreur 403)
     */
    private static function refuser(string $message): void {
        // Nettoyage des tampons de sortie précédents
        if (ob_get_length()) {
            ob_clean();
        }
        
        // Optionnel : Vous pourrez plus tard remplacer ce HTML brut par un rendu de vue natif :
        // Flight::render('public/403', ['message' => $message]);
        
        Flight::halt(403, "
            <!DOCTYPE html>
            <html lang='fr'>
            <head>
                <meta charset='UTF-8'>
                <title>403 - Accès Refusé</title>
                <style>
                    body { font-family: Arial, sans-serif; background: #f8fafc; color: #1e293b; text-align: center; padding: 50px; }
                    .error-container { max-width: 500px; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin: 0 auto; border-top: 4px solid #ef4444; }
                    h1 { color: #ef4444; font-size: 28px; margin-top: 0; }
                    p { color: #64748b; font-size: 16px; line-height: 1.6; }
                    a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
                    a:hover { background: #1d4ed8; }
                </style>
            </head>
            <body>
                <div class='error-container'>
                    <h1>403 - Accès Non Autorisé</h1>
                    <p>" . htmlspecialchars($message) . "</p>
                    <p>Votre rôle actuel : <strong>" . htmlspecialchars($_SESSION['user_role'] ?? 'Visiteur non connecté') . "</strong></p>
                    <a href='/login'>Retour à l'écran de connexion</a>
                </div>
            </body>
            </html>
        ");
        exit;
    }
}

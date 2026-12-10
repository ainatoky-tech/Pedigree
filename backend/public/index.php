<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Views\TwigView;

// 1. Variables d'environnement
Dotenv::createImmutable(__DIR__ . '/..')->load();

// 2. Sécurité : Gestion des erreurs fatales (Rendu HTML propre pour l'utilisateur)
ini_set('display_errors', '1'); // Laissez à '1' le temps de finir le développement
set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/../view/public/500.html');
    exit;
});

// 3. Connexion Base de données (SQLite3 via PDO)
Flight::register('db', PDO::class, [
    'sqlite:' . __DIR__ . '/../' . $_ENV['DB_PATH'],
    null,
    null,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
], function($db) {
    // Activation stricte des clés étrangères pour SQLite
    $db->exec("PRAGMA foreign_keys = ON;");
});

// 4. Moteur de rendu Twig (Version standard sans dépendance Flight)
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../view');
$twigEnvironment = new \Twig\Environment($loader, [
    'cache' => false, // Pas de cache en développement pour voir vos modifications immédiatement
    'debug' => true,
    'autoescape' => 'html',
]);

Flight::register('view', TwigView::class, [$twigEnvironment]);

// 5. CORS (Autorise les requêtes pour vos tests avec Postman ou cURL)
Flight::before('start', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
});

// 6. Gestion de la 404 - Navigation (Rendu HTML)
Flight::map('notFound', function () {
    ob_start();
    Flight::view()->render('public/404', [
        'role' => $_SESSION['user_role'] ?? 'visiteur',
    ]);
    Flight::halt(404, (string) ob_get_clean());
});

// 7. Chargement des routes globales
require __DIR__ . '/../app/routes.php';

Flight::set('flight.log_errors', true);
Flight::start();

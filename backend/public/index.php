<?php
require_once __DIR__ . '/../vendor/autoload.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../config/db.sqlite'], function(PDO $db): void {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    $db->exec('PRAGMA foreign_keys = ON');
    $schema = file_get_contents(__DIR__ . '/../../markdown/sql/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire markdown/sql/schema.sql.');
    }
    $db->exec($schema);
});

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.views.restrict_to_path', true);
require_once __DIR__ . '/../app/routes.php';
Flight::start();

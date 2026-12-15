<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$databasePath = __DIR__ . '/../config/db.sqlite';
$schemaPath = __DIR__ . '/../../markdown/sql/schema.sql';
if (!is_file($schemaPath)) {
    fwrite(STDERR, "Fichier de schéma introuvable : {$schemaPath}\n");
    exit(1);
}

$databaseDirectory = dirname($databasePath);
if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0775, true) && !is_dir($databaseDirectory)) {
    fwrite(STDERR, "Impossible de créer le dossier de la base SQLite : {$databaseDirectory}\n");
    exit(1);
}
if (!is_writable($databaseDirectory) || (is_file($databasePath) && !is_writable($databasePath))) {
    fwrite(STDERR, "Le chemin de la base SQLite n'est pas accessible en écriture : {$databasePath}\n");
    exit(1);
}

try {
    $db = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "Impossible d'ouvrir la base SQLite {$databasePath} : {$e->getMessage()}\n");
    exit(1);
}
$db->exec('PRAGMA foreign_keys = ON');

$tableCount = (int)$db->query("SELECT COUNT(*) FROM sqlite_master
                               WHERE type = 'table' AND name NOT LIKE 'sqlite_%'")->fetchColumn();
if ($tableCount > 0) {
    fwrite(STDERR, "La base contient déjà des tables; aucun schéma n'a été appliqué.\n");
    exit(1);
}

try {
    $schema = file_get_contents($schemaPath);
    if ($schema === false) {
        throw new RuntimeException("Impossible de lire le fichier de schéma.");
    }

    $db->beginTransaction();
    $db->exec($schema);
    $db->commit();
    fwrite(STDOUT, "Schéma SQLite installé dans {$databasePath}.\n");
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Échec de l'installation du schéma : {$e->getMessage()}\n");
    exit(1);
}
